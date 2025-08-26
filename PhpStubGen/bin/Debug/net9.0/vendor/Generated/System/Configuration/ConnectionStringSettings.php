<?php
declare(strict_types=1);

namespace System\Configuration;

/**
 * Stub generated from .NET type System.Configuration.ConnectionStringSettings
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a single, named connection string in the connection strings configuration file section.
 */
class ConnectionStringSettings extends \System\Configuration\ConfigurationElement
{
    /**
     * @var string
     * Gets or sets the  name.
     */
    public $Name;

    /**
     * @var string
     * Gets or sets the connection string.
     */
    public $ConnectionString;

    /**
     * @var string
     * Gets or sets the provider name property.
     */
    public $ProviderName;

    /**
     * Returns a string representation of the object.
     * @return string A string representation of the object.
     */
    public function ToString() {}

}
