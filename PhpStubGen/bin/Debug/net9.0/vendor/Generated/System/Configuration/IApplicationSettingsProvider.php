<?php
declare(strict_types=1);

namespace System\Configuration;

/**
 * Stub generated from .NET type System.Configuration.IApplicationSettingsProvider
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines extended capabilities for client-based application settings providers.
 */
interface IApplicationSettingsProvider
{
    /**
     * Returns the value of the specified settings property for the previous version of the same application.
     * @param \System\Configuration\SettingsContext $context A  describing the current application usage.
     * @param \System\Configuration\SettingsProperty $property The  whose value is to be returned.
     * @return \System\Configuration\SettingsPropertyValue A  containing the value of the specified property setting as it was last set in the previous version of the application; or  if the setting cannot be found.
     */
    public function GetPreviousVersion($context, $property);

    /**
     * Resets the application settings associated with the specified application to their default values.
     * @param \System\Configuration\SettingsContext $context A  describing the current application usage.
     * @return void
     */
    public function Reset($context);

    /**
     * Indicates to the provider that the application has been upgraded. This offers the provider an opportunity to upgrade its stored settings as appropriate.
     * @param \System\Configuration\SettingsContext $context A  describing the current application usage.
     * @param \System\Configuration\SettingsPropertyCollection $properties A  containing the settings property group whose values are to be retrieved.
     * @return void
     */
    public function Upgrade($context, $properties);

}
