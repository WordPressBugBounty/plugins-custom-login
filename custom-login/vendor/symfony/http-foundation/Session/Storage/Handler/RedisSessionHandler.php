<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\Component\HttpFoundation\Session\Storage\Handler;

use Predis\Response\ErrorInterface;
use Relay\Relay;
use Symfony\Contracts\Service\ResetInterface;

/**
 * Redis based session storage handler based on the Redis class
 * provided by the PHP redis extension.
 *
 * @author Dalibor Karlović <dalibor@flexolabs.io>
 */
class RedisSessionHandler extends AbstractSessionHandler implements ClearableSessionHandlerInterface
{
    /**
     * @var \Predis\ClientInterface|\Redis|\RedisArray|\RedisCluster|\Relay\Relay
     */
    private $redis;
    /**
     * Key prefix for shared environments.
     */
    private string $prefix;

    /**
     * Time to live in seconds.
     * @var \Closure|int|null
     */
    private $ttl;

    /**
     * List of available options:
     *  * prefix: The prefix to use for the keys in order to avoid collision on the Redis server
     *  * ttl: The time to live in seconds.
     *
     * @throws \InvalidArgumentException When unsupported client or options are passed
     * @param \Predis\ClientInterface|\Redis|\RedisArray|\RedisCluster|\Relay\Relay $redis
     */
    public function __construct(
        $redis,
        array $options = []
    ) {
        $this->redis = $redis;
        if ($diff = array_diff(array_keys($options), ['prefix', 'ttl'])) {
            throw new \InvalidArgumentException(\sprintf('The following options are not supported "%s".', implode(', ', $diff)));
        }

        $this->prefix = $options['prefix'] ?? 'sf_s';
        $this->ttl = $options['ttl'] ?? null;
    }

    /**
     * @return string|false
     */
    protected function doRead(string $sessionId)
    {
        $data = $this->redis->get($this->prefix.$sessionId);

        return $data instanceof ErrorInterface ? false : ($data ?: '');
    }

    protected function doWrite(string $sessionId, string $data): bool
    {
        $ttl = ($this->ttl instanceof \Closure ? ($this->ttl)() : $this->ttl) ?? \ini_get('session.gc_maxlifetime');
        $result = $this->redis->setEx($this->prefix.$sessionId, (int) $ttl, $data);

        return $result && !$result instanceof ErrorInterface;
    }

    protected function doDestroy(string $sessionId): bool
    {
        static $unlink = true;

        if ($unlink) {
            try {
                $unlink = false !== $this->redis->unlink($this->prefix.$sessionId);
            } catch (\Throwable $exception) {
                $unlink = false;
            }
        }

        if (!$unlink) {
            $this->redis->del($this->prefix.$sessionId);
        }

        return true;
    }

    #[\ReturnTypeWillChange]
    public function close(): bool
    {
        return true;
    }

    /**
     * @return int|false
     */
    public function gc(int $maxlifetime)
    {
        return 0;
    }

    public function updateTimestamp(string $sessionId, string $data): bool
    {
        // PHP 8.6 calls updateTimestamp() instead of write() for a session that is still empty
        if ('' === $data || (\function_exists('igbinary_serialize') && igbinary_serialize([]) === $data)) {
            return $this->destroy($sessionId);
        }

        $ttl = ($this->ttl instanceof \Closure ? ($this->ttl)() : $this->ttl) ?? \ini_get('session.gc_maxlifetime');

        return $this->redis->expire($this->prefix.$sessionId, (int) $ttl);
    }

    public function clear(): void
    {
        if ($this->redis instanceof \Predis\ClientInterface) {
            $cursor = 0;
            do {
                [$cursor, $keys] = $this->redis->scan($cursor, 'MATCH', $this->prefix.'*', 'COUNT', 1000);
                if ($keys) {
                    $this->redis->del($keys);
                }
            } while ($cursor);

            return;
        }

        if ($this->redis instanceof \RedisCluster) {
            foreach ($this->redis->_masters() as $master) {
                $cursor = null;
                do {
                    $keys = $this->redis->scan($cursor, $master, $this->prefix.'*', 1000);
                    if ($keys) {
                        $this->redis->del(...$keys);
                    }
                } while ($cursor);
            }

            return;
        }

        if ($this->redis instanceof \RedisArray) {
            foreach ($this->redis->_hosts() as $host) {
                $instance = $this->redis->_instance($host);
                $cursor = null;
                do {
                    $keys = $instance->scan($cursor, $this->prefix.'*', 1000);
                    if ($keys) {
                        $instance->del(...$keys);
                    }
                } while ($cursor);
            }

            return;
        }

        $cursor = null;
        do {
            $keys = $this->redis->scan($cursor, $this->prefix.'*', 1000);
            if ($keys) {
                $this->redis->del(...$keys);
            }
        } while ($cursor);
    }

    /**
     * Closes the connection when it reconnects lazily on next use.
     */
    public function shutdown(): void
    {
        if ($this->redis instanceof ResetInterface) {
            $this->redis->reset();
        }
    }
}
