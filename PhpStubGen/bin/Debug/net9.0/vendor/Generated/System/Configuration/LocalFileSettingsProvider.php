<?php
declare(strict_types=1);

namespace System\Configuration;

/**
 * Stub generated from .NET type System.Configuration.LocalFileSettingsProvider
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides persistence for application settings classes.
 */
class LocalFileSettingsProvider extends \System\Configuration\SettingsProvider implements \System\Configuration\IApplicationSettingsProvider
{
    /**
     * @var string
     * Gets or sets the name of the currently running application.
     */
    public $ApplicationName;

    /**
     * Initializes the provider.
     * @param string $name The friendly name of the provider.
     * @param \System\Collections\Specialized\NameValueCollection $values A collection of the name/value pairs representing the provider-specific attributes specified in the configuration for this provider.
     * @return void
     */
    public function Initialize($name, $values) {}

    /**
     * Returns the collection of setting property values for the specified application instance and settings property group.
     * @param \System\Configuration\SettingsContext $context A  describing the current application usage.
     * @param \System\Configuration\SettingsPropertyCollection $properties A  containing the settings property group whose values are to be retrieved.
     * @return \System\Configuration\SettingsPropertyValueCollection A  containing the values for the specified settings property group.
     */
    public function GetPropertyValues($context, $properties) {}

    /**
     * Sets the values of the specified group of property settings.
     * @param \System\Configuration\SettingsContext $context A  describing the current application usage.
     * @param \System\Configuration\SettingsPropertyValueCollection $values A  representing the group of property settings to set.
     * @return void
     */
    public function SetPropertyValues($context, $values) {}

    /**
     * Resets all application settings properties associated with the specified application to their default values.
     * @param \System\Configuration\SettingsContext $context A  describing the current application usage.
     * @return void
     */
    public function Reset($context) {}

    /**
     * Attempts to migrate previous user-scoped settings from a previous version of the same application.
     * @param \System\Configuration\SettingsContext $context A  describing the current application usage.
     * @param \System\Configuration\SettingsPropertyCollection $properties A  containing the settings property group whose values are to be retrieved.
     * @return void
     */
    public function Upgrade($context, $properties) {}

    /**
     * Returns the value of the named settings property for the previous version of the same application.
     * @param \System\Configuration\SettingsContext $context A  that describes where the application settings property is used.
     * @param \System\Configuration\SettingsProperty $property The  whose value is to be returned.
     * @return \System\Configuration\SettingsPropertyValue A  representing the application setting if found; otherwise, .
     */
    public function GetPreviousVersion($context, $property) {}

}
