<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\Component\HttpFoundation;

/**
 * Cache directives addressed to one cache, as defined by RFC 9213.
 *
 * A cache that knows itself as "CDN" reads "CDN-Cache-Control" and ignores
 * "Cache-Control"; every other cache does the opposite. That makes it possible
 * to keep a response for hours in a CDN while telling browsers not to store it.
 *
 * There is no "s-maxage" counterpart to setMaxAge(): the target already names
 * the cache the directives are for, and "max-age" is the only one every cache
 * implementing RFC 9213 is required to honour.
 *
 * @see https://www.rfc-editor.org/rfc/rfc9213.html
 *
 * @author David Buchmann <mail@davidbu.ch>
 */
final class TargetedCacheControl
{
    /**
     * @readonly
     */
    private ResponseHeaderBag $headers;
    /**
     * RFC 9213 section 2: the target is a token, matched case-insensitively.
     */
    private const TARGET_REGEX = '/^[!#$%&\'*+.^_`|~0-9A-Za-z-]+$/D';

    /**
     * @readonly
     */
    private string $header;

    /**
     * @param string $target The cache the directives are addressed to, e.g. "CDN"
     *
     * @throws \InvalidArgumentException When the target is not a valid token
     */
    public function __construct(
        ResponseHeaderBag $headers,
        string $target
    ) {
        $this->headers = $headers;
        if (!preg_match(self::TARGET_REGEX, $target)) {
            throw new \InvalidArgumentException(\sprintf('The cache-control target "%s" is not a valid token.', $target));
        }

        $this->header = $target.'-Cache-Control';
    }

    /**
     * @return static
     */
    public function setMaxAge(int $value)
    {
        return $this->set('max-age', (string) $value);
    }

    /**
     * @return static
     */
    public function setStaleWhileRevalidate(int $value)
    {
        return $this->set('stale-while-revalidate', (string) $value);
    }

    /**
     * @return static
     */
    public function setStaleIfError(int $value)
    {
        return $this->set('stale-if-error', (string) $value);
    }

    /**
     * @return static
     */
    public function setPublic()
    {
        return $this->set('public')->remove('private');
    }

    /**
     * @return static
     */
    public function setPrivate()
    {
        return $this->set('private')->remove('public');
    }

    /**
     * @return static
     */
    public function setImmutable(bool $immutable = true)
    {
        return $immutable ? $this->set('immutable') : $this->remove('immutable');
    }

    /**
     * @return static
     */
    public function setNoStore(bool $noStore = true)
    {
        return $noStore ? $this->set('no-store') : $this->remove('no-store');
    }

    /**
     * Adds or replaces a directive, for the ones this class does not model.
     *
     * Passing false removes the directive.
     * @param bool|string $value
     * @return static
     */
    public function set(string $directive, $value = true)
    {
        if (false === $value) {
            return $this->remove($directive);
        }

        $directives = $this->all();
        $directives[strtolower($directive)] = $value;

        return $this->write($directives);
    }

    /**
     * @return static
     */
    public function remove(string $directive)
    {
        $directives = $this->all();
        unset($directives[strtolower($directive)]);

        return $this->write($directives);
    }

    public function has(string $directive): bool
    {
        return \array_key_exists(strtolower($directive), $this->all());
    }

    /**
     * @return bool|string|null
     */
    public function get(string $directive)
    {
        return $this->all()[strtolower($directive)] ?? null;
    }

    /**
     * @return array<string, bool|string>
     */
    public function all(): array
    {
        if (!$header = $this->headers->all($this->header)) {
            return [];
        }

        return HeaderUtils::combine(HeaderUtils::split(implode(', ', $header), ',='));
    }

    /**
     * @param array<string, bool|string> $directives
     * @return static
     */
    private function write(array $directives)
    {
        if (!$directives) {
            $this->headers->remove($this->header);

            return $this;
        }

        ksort($directives);
        $this->headers->set($this->header, HeaderUtils::toString($directives, ','));

        return $this;
    }
}
