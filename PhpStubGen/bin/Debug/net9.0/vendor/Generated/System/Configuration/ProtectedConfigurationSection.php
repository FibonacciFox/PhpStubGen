<?php
declare(strict_types=1);

namespace System\Configuration;

/**
 * Stub generated from .NET type System.Configuration.ProtectedConfigurationSection
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides programmatic access to the  configuration section. This class cannot be inherited.
 */
class ProtectedConfigurationSection extends \System\Configuration\ConfigurationSection
{
    /**
     * @var \System\Configuration\ProviderSettingsCollection
     * Gets a  collection of all the  objects in all participating configuration files.
     */
    public $Providers;

    /**
     * @var string
     * Gets or sets the name of the default  object in the  collection property.
     */
    public $DefaultProvider;

}
