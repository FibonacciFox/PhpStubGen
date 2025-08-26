<?php
declare(strict_types=1);

namespace System\Configuration;

/**
 * Stub generated from .NET type System.Configuration.AppSettingsSection
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides configuration system support for the  configuration section. This class cannot be inherited.
 */
class AppSettingsSection extends \System\Configuration\ConfigurationSection
{
    /**
     * @var \System\Configuration\KeyValueConfigurationCollection
     * Gets a collection of key/value pairs that contains application settings.
     */
    public $Settings;

    /**
     * @var string
     * Gets or sets a configuration file that provides additional settings or overrides the settings specified in the  element.
     */
    public $File;

}
