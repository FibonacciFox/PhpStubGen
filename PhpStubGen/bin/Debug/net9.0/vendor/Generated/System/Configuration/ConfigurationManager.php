<?php
declare(strict_types=1);

namespace System\Configuration;

/**
 * Stub generated from .NET type System.Configuration.ConfigurationManager
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides access to configuration files for client applications. This class cannot be inherited.
 */
abstract class ConfigurationManager
{
    /**
     * @var \System\Collections\Specialized\NameValueCollection
     * Gets the  data for the current application's default configuration.
     */
    public static $AppSettings;

    /**
     * @var \System\Configuration\ConnectionStringSettingsCollection
     * Gets the  data for the current application's default configuration.
     */
    public static $ConnectionStrings;

    /**
     * @method \System\Configuration\Configuration OpenExeConfiguration(string $exePath)
     * @method \System\Configuration\Configuration OpenMappedExeConfiguration(\System\Configuration\ExeConfigurationFileMap $fileMap, \System\Configuration\ConfigurationUserLevel $userLevel, bool $preLoad)
     */
    /**
     * Retrieves a specified configuration section for the current application's default configuration.
     * @param string $sectionName The configuration section path and name. Node names are separated by forward slashes, for example "system.net/mailSettings/smtp".
     * @return \System\Object The specified  object, or  if the section does not exist.
     */
    public static function GetSection($sectionName) {}

    /**
     * Refreshes the named section so the next time that it is retrieved it will be re-read from disk.
     * @param string $sectionName The configuration section name or the configuration path and section name of the section to refresh.
     * @return void
     */
    public static function RefreshSection($sectionName) {}

    /**
     * Opens the machine configuration file on the current computer as a  object.
     * @return \System\Configuration\Configuration The machine configuration file.
     */
    public static function OpenMachineConfiguration() {}

    /**
     * Opens the machine configuration file as a  object that uses the specified file mapping.
     * @param \System\Configuration\ConfigurationFileMap $fileMap The configuration file to use instead of the application default configuration file.
     * @return \System\Configuration\Configuration The machine configuration file.
     */
    public static function OpenMappedMachineConfiguration($fileMap) {}

    /**
     * Opens the configuration file for the current application as a  object.
     * @param \System\Configuration\ConfigurationUserLevel $userLevel One of the enumeration values that specifies the user level for which you are opening the configuration.
     * @return \System\Configuration\Configuration The configuration file for the current application.
     */
    public static function OpenExeConfiguration($userLevel) {}

    /**
     * Opens the specified client configuration file as a  object that uses the specified file mapping and user level.
     * @param \System\Configuration\ExeConfigurationFileMap $fileMap The configuration file to use instead of the application default configuration file.
     * @param \System\Configuration\ConfigurationUserLevel $userLevel One of the enumeration values that specifies the user level for which you are opening the configuration.
     * @return \System\Configuration\Configuration The configuration object.
     */
    public static function OpenMappedExeConfiguration($fileMap, $userLevel) {}

}
