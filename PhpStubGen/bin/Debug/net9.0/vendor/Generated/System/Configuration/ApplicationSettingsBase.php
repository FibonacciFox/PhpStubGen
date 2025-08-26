<?php
declare(strict_types=1);

namespace System\Configuration;

/**
 * Stub generated from .NET type System.Configuration.ApplicationSettingsBase
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Acts as a base class for deriving concrete wrapper classes to implement the application settings feature in Window Forms applications.
 */
abstract class ApplicationSettingsBase extends \System\Configuration\SettingsBase implements \System\ComponentModel\INotifyPropertyChanged
{
    /**
     * @var \System\Configuration\SettingsContext
     * Gets the application settings context associated with the settings group.
     */
    public $Context;

    /**
     * @var \System\Configuration\SettingsPropertyCollection
     * Gets the collection of settings properties in the wrapper.
     */
    public $Properties;

    /**
     * @var \System\Configuration\SettingsPropertyValueCollection
     * Gets a collection of property values.
     */
    public $PropertyValues;

    /**
     * @var \System\Configuration\SettingsProviderCollection
     * Gets the collection of application settings providers used by the wrapper.
     */
    public $Providers;

    /**
     * @var string
     * Gets or sets the settings key for the application settings group.
     */
    public $SettingsKey;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs after the value of an application settings property is changed.
     * Use: $hook = $this->PropertyChanged->add(callable $callback);
     */
    public $PropertyChanged;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs before the value of an application settings property is changed.
     * Use: $hook = $this->SettingChanging->add(callable $callback);
     */
    public $SettingChanging;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs after the application settings are retrieved from storage.
     * Use: $hook = $this->SettingsLoaded->add(callable $callback);
     */
    public $SettingsLoaded;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs before values are saved to the data store.
     * Use: $hook = $this->SettingsSaving->add(callable $callback);
     */
    public $SettingsSaving;

    /**
     * Returns the value of the named settings property for the previous version of the same application.
     * @param string $propertyName A  containing the name of the settings property whose value is to be returned.
     * @return \System\Object An  containing the value of the specified  if found; otherwise, .
     */
    public function GetPreviousVersion($propertyName) {}

    /**
     * Refreshes the application settings property values from persistent storage.
     * @return void
     */
    public function Reload() {}

    /**
     * Restores the persisted application settings values to their corresponding default properties.
     * @return void
     */
    public function Reset() {}

    /**
     * Stores the current values of the application settings properties.
     * @return void
     */
    public function Save() {}

    /**
     * Updates application settings to reflect a more recent installation of the application.
     * @return void
     */
    public function Upgrade() {}

    /**
     * @param \System\ComponentModel\PropertyChangedEventHandler $value
     * @return void
     */
    public function add_PropertyChanged($value) {}

    /**
     * @param \System\ComponentModel\PropertyChangedEventHandler $value
     * @return void
     */
    public function remove_PropertyChanged($value) {}

}
