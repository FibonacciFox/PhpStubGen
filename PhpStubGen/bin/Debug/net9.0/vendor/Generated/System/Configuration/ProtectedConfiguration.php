<?php
declare(strict_types=1);

namespace System\Configuration;

/**
 * Stub generated from .NET type System.Configuration.ProtectedConfiguration
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides access to the protected-configuration providers for the current application's configuration file.
 */
abstract class ProtectedConfiguration
{
    /**
     * @var \System\Configuration\ProtectedConfigurationProviderCollection
     * Gets a collection of the installed protected-configuration providers.
     */
    public static $Providers;

    /**
     * @var string
     * Gets the name of the default protected-configuration provider.
     */
    public static $DefaultProvider;

}
