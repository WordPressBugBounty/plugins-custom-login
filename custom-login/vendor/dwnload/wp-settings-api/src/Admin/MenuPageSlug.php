<?php

declare(strict_types=1);

namespace Dwnload\WpSettingsApi\Admin;

/**
 * Interface MenuPageSlug.
 *
 * This class defines constants to use as the parent slug for attaching submenu
 * pages to built-in WordPress admin pages.
 * @since 2.2.0
 * @package Dwnload\WpSettingsApi\Admi
 */
interface MenuPageSlug
{

    /**
     * Slugs to use as parents for the built-in WordPress menu pages.
     * @var string
     */
    public const DASHBOARD = 'index.php';
    /**
     * @var string
     */
    public const POSTS = 'edit.php';
    /**
     * @var string
     */
    public const MEDIA = 'upload.php';
    /**
     * @var string
     */
    public const PAGES = self::POSTS . '?post_type=page';
    /**
     * @var string
     */
    public const COMMENTS = 'edit-comments.php';
    /**
     * @var string
     */
    public const CUSTOM_POST_TYPE_S = self::POSTS . '?post_type=%s';
    /**
     * @var string
     */
    public const APPEARANCE = 'themes.php';
    /**
     * @var string
     */
    public const PLUGINS = 'plugins.php';
    /**
     * @var string
     */
    public const USERS = 'users.php';
    /**
     * @var string
     */
    public const TOOLS = 'tools.php';
    /**
     * @var string
     */
    public const SETTINGS = 'options-general.php';
    /**
     * @var string
     */
    public const NETWORK_SETTINGS = 'settings.php';
}
