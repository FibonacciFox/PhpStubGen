<?php
declare(strict_types=1);

namespace System\Configuration;

/**
 * Stub generated from .NET type System.Configuration.ExeConfigurationFileMap
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines the configuration file mapping for an .exe application. This class cannot be inherited.
 */
class ExeConfigurationFileMap extends \System\Configuration\ConfigurationFileMap
{
    /**
     * @var string
     * Gets or sets the name of the configuration file.
     */
    public $ExeConfigFilename;

    /**
     * @var string
     * Gets or sets the name of the configuration file for the roaming user.
     */
    public $RoamingUserConfigFilename;

    /**
     * @var string
     * Gets or sets the name of the configuration file for the local user.
     */
    public $LocalUserConfigFilename;

    /**
     * Creates a copy of the existing  object.
     * @return \System\Object An  object.
     */
    public function Clone() {}

}
