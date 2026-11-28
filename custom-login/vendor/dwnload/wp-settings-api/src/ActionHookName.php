<?php

declare(strict_types=1);

namespace Dwnload\WpSettingsApi;

/**
 * Interface WpSettingsApiHooks
 * @package Dwnload\WpSettingsApi
 */
interface ActionHookName
{

    /**
     * @var string
     */
    public const ADMIN_SETTINGS_ADMIN_SCRIPTS = WpSettingsApi::FILTER_PREFIX . 'admin_scripts';
    /**
     * @var string
     */
    public const ADMIN_SETTINGS_ADMIN_STYLES = WpSettingsApi::FILTER_PREFIX . 'admin_styles';
    /**
     * @var string
     */
    public const ADMIN_SETTINGS_LOCALIZE_SCRIPT = WpSettingsApi::FILTER_PREFIX . 'localize_script';
    /**
     * @var string
     */
    public const AFTER_SETTINGS_SECTIONS_FORM = WpSettingsApi::ACTION_PREFIX . 'after_settings_sections_form';
    /**
     * @var string
     */
    public const FORM_BOTTOM = WpSettingsApi::ACTION_PREFIX . 'form_bottom';
    /**
     * @var string
     */
    public const FORM_TOP = WpSettingsApi::ACTION_PREFIX . 'form_top';
    /**
     * @var string
     */
    public const SETTINGS_BEFORE_SUBMIT_BUTTON = WpSettingsApi::ACTION_PREFIX . 'before_submit_button';
    /**
     * @var string
     */
    public const SETTINGS_SETTINGS_SIDEBARS = WpSettingsApi::ACTION_PREFIX . 'settings_sidebars';
    /**
     * @var string
     */
    public const SETTINGS_STICKY_ADMIN_NOTICE = WpSettingsApi::ACTION_PREFIX . 'sticky_admin_notice';
}
