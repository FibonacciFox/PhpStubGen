<?php
declare(strict_types=1);

namespace System\Configuration\Internal;

/**
 * Stub generated from .NET type System.Configuration.Internal.IInternalConfigRecord
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines interfaces used by internal .NET structures to support creation of new configuration records.
 */
interface IInternalConfigRecord
{
    /**
     * @property string $ConfigPath Gets a string representing a configuration file path.
     * @property string $StreamName Returns the name of a  object performing I/O tasks on the configuration file.
     * @property bool $HasInitErrors Returns a value indicating whether an error occurred during initialization of a configuration object.
     */
    /**
     * Grants the configuration object the permission to throw an exception if an error occurs during initialization.
     * @return void
     */
    public function ThrowIfInitErrors();

    /**
     * Returns an  instance representing a section of a configuration file.
     * @param string $configKey A string representing a key to a configuration section.
     * @return \System\Object An  instance representing a section of a configuration file.
     */
    public function GetSection($configKey);

    /**
     * Returns an object representing a section of a configuration from the last-known-good (LKG) configuration.
     * @param string $configKey A string representing a key to a configuration section.
     * @return \System\Object An  instance representing the section of the last-known-good configuration specified by .
     */
    public function GetLkgSection($configKey);

    /**
     * Causes a specified section of the configuration object to be reinitialized.
     * @param string $configKey A string representing a key to a configuration section that is to be refreshed.
     * @return void
     */
    public function RefreshSection($configKey);

    /**
     * Removes a configuration record.
     * @return void
     */
    public function Remove();

}
