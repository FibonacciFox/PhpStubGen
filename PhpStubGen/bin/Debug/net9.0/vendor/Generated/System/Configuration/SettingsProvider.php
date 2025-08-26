<?php
declare(strict_types=1);

namespace System\Configuration;

/**
 * Stub generated from .NET type System.Configuration.SettingsProvider
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Acts as a base class for deriving custom settings providers in the application settings architecture.
 */
abstract class SettingsProvider extends \System\Configuration\Provider\ProviderBase
{
    /**
     * @var string
     * Gets or sets the name of the currently running application.
     */
    public $ApplicationName;

    /**
     * Returns the collection of settings property values for the specified application instance and settings property group.
     * @param \System\Configuration\SettingsContext $context A  describing the current application use.
     * @param \System\Configuration\SettingsPropertyCollection $collection A  containing the settings property group whose values are to be retrieved.
     * @return \System\Configuration\SettingsPropertyValueCollection A  containing the values for the specified settings property group.
     */
    public function GetPropertyValues($context, $collection) {}

    /**
     * Sets the values of the specified group of property settings.
     * @param \System\Configuration\SettingsContext $context A  describing the current application usage.
     * @param \System\Configuration\SettingsPropertyValueCollection $collection A  representing the group of property settings to set.
     * @return void
     */
    public function SetPropertyValues($context, $collection) {}

}
