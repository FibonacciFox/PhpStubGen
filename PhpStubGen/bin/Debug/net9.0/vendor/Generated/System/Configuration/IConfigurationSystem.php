<?php
declare(strict_types=1);

namespace System\Configuration;

/**
 * Stub generated from .NET type System.Configuration.IConfigurationSystem
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides standard configuration methods.
 */
interface IConfigurationSystem
{
    /**
     * Gets the specified configuration.
     * @param string $configKey The configuration key.
     * @return \System\Object The object representing the configuration.
     */
    public function GetConfig($configKey);

    /**
     * Used for initialization.
     * @return void
     */
    public function Init();

}
