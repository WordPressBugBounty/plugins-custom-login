<?php

declare(strict_types=1);

namespace TheFrosty\WpUtilities\Integration\CarbonFields;

/**
 * Interface TypeInterface
 * @package TheFrosty\WpUtilities\Integration\CarbonFields
 */
interface TypeInterface
{
    /**
     * @var string
     */
    public const COMMENT_META = 'comment_meta';
    /**
     * @var string
     */
    public const POST_META = 'post_meta';
    /**
     * @var string
     */
    public const TERM_META = 'term_meta';
    /**
     * @var string
     */
    public const THEME_OPTIONS = 'theme_options';
    /**
     * @var string
     */
    public const USER_META = 'user_meta';
}
