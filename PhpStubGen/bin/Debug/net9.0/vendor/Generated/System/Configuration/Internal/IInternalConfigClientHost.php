<?php
declare(strict_types=1);

namespace System\Configuration\Internal;

/**
 * Stub generated from .NET type System.Configuration.Internal.IInternalConfigClientHost
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines interfaces that allow the internal .NET infrastructure to customize configuration.
 */
interface IInternalConfigClientHost
{
    /**
     * Returns a value indicating whether a configuration file path is the same as a currently known application configuration file path.
     * @param string $configPath A string representing the path to the application configuration file.
     * @return bool if a string representing a configuration path is the same as a path to the application configuration file;  if a string representing a configuration path is not the same as a path to the application configuration file.
     */
    public function IsExeConfig($configPath);

    /**
     * Returns a value indicating whether a configuration file path is the same as the configuration file path for the currently known roaming user.
     * @param string $configPath A string representing the path to an application configuration file.
     * @return bool if a string representing a configuration path is the same as a path to a known roaming user configuration file; otherwise, .
     */
    public function IsRoamingUserConfig($configPath);

    /**
     * Returns a value indicating whether a configuration file path is the same as the configuration file path for the currently known local user.
     * @param string $configPath A string representing the path to the application configuration file.
     * @return bool if a string representing a configuration path is the same as a path to a known local user configuration file; otherwise, .
     */
    public function IsLocalUserConfig($configPath);

    /**
     * Returns the path to the application configuration file.
     * @return string A string representing the path to the application configuration file.
     */
    public function GetExeConfigPath();

    /**
     * Returns a string representing the path to the known roaming user configuration file.
     * @return string A string representing the path to the known roaming user configuration file.
     */
    public function GetRoamingUserConfigPath();

    /**
     * Returns a string representing the path to the known local user configuration file.
     * @return string A string representing the path to the known local user configuration file.
     */
    public function GetLocalUserConfigPath();

}
