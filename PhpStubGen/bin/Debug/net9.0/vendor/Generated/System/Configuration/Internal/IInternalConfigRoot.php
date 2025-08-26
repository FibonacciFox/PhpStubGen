<?php
declare(strict_types=1);

namespace System\Configuration\Internal;

/**
 * Stub generated from .NET type System.Configuration.Internal.IInternalConfigRoot
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines interfaces used by internal .NET structures to support a configuration root object.
 */
interface IInternalConfigRoot
{
    /**
     * @property bool $IsDesignTime Returns a value indicating whether the configuration is a design-time configuration.
     * @property \Pchp\Core\ClrEvent $ConfigChanged Represents the method that handles the  event of an  object.
     * @property \Pchp\Core\ClrEvent $ConfigRemoved Represents the method that handles the  event of a  object.
     */
    /**
     * Initializes a configuration object.
     * @param \System\Configuration\Internal\IInternalConfigHost $host An  object.
     * @param bool $isDesignTime if design time;  if run time.
     * @return void
     */
    public function Init($host, $isDesignTime);

    /**
     * Returns an  representing the data in a section of a configuration file.
     * @param string $section A string representing a section of a configuration file.
     * @param string $configPath A string representing the path to a configuration file.
     * @return \System\Object An  representing the data in a section of a configuration file.
     */
    public function GetSection($section, $configPath);

    /**
     * Returns a value representing the file path of the nearest configuration ancestor that has configuration data.
     * @param string $configPath The path of configuration file.
     * @return string A string representing the file path of the nearest configuration ancestor that has configuration data.
     */
    public function GetUniqueConfigPath($configPath);

    /**
     * Returns an  object representing a unique configuration record for given configuration path.
     * @param string $configPath The path of the configuration file.
     * @return \System\Configuration\Internal\IInternalConfigRecord An  object representing a unique configuration record for a given configuration path.
     */
    public function GetUniqueConfigRecord($configPath);

    /**
     * Returns an  object representing a configuration specified by a configuration path.
     * @param string $configPath A string representing the path to a configuration file.
     * @return \System\Configuration\Internal\IInternalConfigRecord An  object representing a configuration specified by .
     */
    public function GetConfigRecord($configPath);

    /**
     * Finds and removes a configuration record and all its children for a given configuration path.
     * @param string $configPath The path of the configuration file.
     * @return void
     */
    public function RemoveConfig($configPath);

}
