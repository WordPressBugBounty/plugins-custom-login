<?php

declare(strict_types=1);

namespace TheFrosty\WpUtilities\Integration\CarbonFields;

/**
 * Interface TypeInterface
 * @package TheFrosty\WpUtilities\Integration\CarbonFields
 */
interface FieldsInterface
{
    /**
     * @var string
     */
    public const ASSOCIATION = 'association';
    /**
     * @var string
     */
    public const CHECKBOX = 'checkbox';
    /**
     * @var string
     */
    public const COLOR = 'color';
    /**
     * @var string
     */
    public const DATE = 'date';
    /**
     * @var string
     */
    public const DATE_TIME = 'date_time';
    /**
     * @var string
     */
    public const FILE = 'file';
    /**
     * @var string
     */
    public const HIDDEN = 'hidden';
    /**
     * @var string
     */
    public const HTML = 'html';
    /**
     * @var string
     */
    public const RADIO = 'radio';
    /**
     * @var string
     */
    public const SELECT = 'select';
    /**
     * @var string
     */
    public const TEXT = 'text';
    /**
     * @var string
     */
    public const TEXTAREA = 'textarea';
    /**
     * @var string
     */
    public const TIME = 'time';
}
