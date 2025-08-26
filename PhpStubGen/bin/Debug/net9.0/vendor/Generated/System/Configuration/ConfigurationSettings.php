<?php
declare(strict_types=1);

namespace System\Configuration;

/**
 * Stub generated from .NET type System.Configuration.ConfigurationSettings
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides runtime versions 1.0 and 1.1 support for reading configuration sections and common configuration settings.
 */
class ConfigurationSettings
{
    /**
     * @var \System\Collections\Specialized\NameValueCollection
     * Gets a read-only collection of the application settings from the configuration file.
     */
    public static $AppSettings;

    /**
     * Returns the  object for the passed configuration section name and path.
     * @param string $sectionName A configuration name and path, such as "system.net/settings".
     * @return \System\Object The  object for the passed configuration section name and path.
     */
    public static function GetConfig($sectionName) {}

}
