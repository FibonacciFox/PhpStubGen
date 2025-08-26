<?php
declare(strict_types=1);

namespace System\Configuration;

/**
 * Stub generated from .NET type System.Configuration.SettingChangingEventArgs
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides data for the  event.
 */
class SettingChangingEventArgs extends \System\ComponentModel\CancelEventArgs
{
    /**
     * @var \System\Object
     * Gets the new value being assigned to the application settings property.
     */
    public $NewValue;

    /**
     * @var string
     * Gets the application settings property category.
     */
    public $SettingClass;

    /**
     * @var string
     * Gets the name of the application setting associated with the application settings property.
     */
    public $SettingName;

    /**
     * @var string
     * Gets the application settings key associated with the property.
     */
    public $SettingKey;

}
