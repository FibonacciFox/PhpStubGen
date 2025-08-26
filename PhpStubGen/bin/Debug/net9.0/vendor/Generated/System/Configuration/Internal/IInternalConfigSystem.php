<?php
declare(strict_types=1);

namespace System\Configuration\Internal;

/**
 * Stub generated from .NET type System.Configuration.Internal.IInternalConfigSystem
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines an interface used by .NET to initialize application configuration properties.
 */
interface IInternalConfigSystem
{
    /**
     * @property bool $SupportsUserConfig Gets a value indicating whether the user configuration is supported.
     */
    /**
     * Returns the configuration object based on the specified key.
     * @param string $configKey The configuration key value.
     * @return \System\Object A configuration object.
     */
    public function GetSection($configKey);

    /**
     * Refreshes the configuration system based on the specified section name.
     * @param string $sectionName The name of the configuration section.
     * @return void
     */
    public function RefreshConfig($sectionName);

}
