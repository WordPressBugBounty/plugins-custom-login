<?php

declare(strict_types=1);

namespace DI\Attribute;

use Attribute;

/**
 * "Injectable" attribute.
 *
 * Marks a class as injectable
 *
 * @api
 *
 * @author Domenic Muskulus <domenic@muskulus.eu>
 * @author Matthieu Napoli <matthieu@mnapoli.fr>
 */
#[Attribute(Attribute::TARGET_CLASS)]
class Injectable
{
    /**
     * @var bool|null
     */
    private ?bool $lazy = null;
    /**
     * @param bool|null $lazy Should the object be lazy-loaded.
     */
    public function __construct(?bool $lazy = null)
    {
        $this->lazy = $lazy;
    }

    public function isLazy() : ?bool
    {
        return $this->lazy;
    }
}
