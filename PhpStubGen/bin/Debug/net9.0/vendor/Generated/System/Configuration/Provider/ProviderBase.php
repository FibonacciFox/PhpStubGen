<?php
declare(strict_types=1);

namespace System\Configuration\Provider;

/**
 * Stub generated from .NET type System.Configuration.Provider.ProviderBase
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides a base implementation for the extensible provider model.
 */
abstract class ProviderBase
{
    /**
     * @var string
     * Gets the friendly name used to refer to the provider during configuration.
     */
    public $Name;

    /**
     * @var string
     * Gets a brief, friendly description suitable for display in administrative tools or other user interfaces (UIs).
     */
    public $Description;

    /**
     * Initializes the configuration builder.
     * @param string $name The friendly name of the provider.
     * @param \System\Collections\Specialized\NameValueCollection $config A collection of the name/value pairs representing the provider-specific attributes specified in the configuration for this provider.
     * @return void
     */
    public function Initialize($name, $config) {}

}
