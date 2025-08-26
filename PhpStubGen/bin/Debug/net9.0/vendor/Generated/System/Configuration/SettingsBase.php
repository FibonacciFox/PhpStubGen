<?php
declare(strict_types=1);

namespace System\Configuration;

/**
 * Stub generated from .NET type System.Configuration.SettingsBase
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides the base class used to support user property settings.
 */
abstract class SettingsBase
{
    /**
     * @var \System\Configuration\SettingsPropertyCollection
     * Gets the collection of settings properties.
     */
    public $Properties;

    /**
     * @var \System\Configuration\SettingsProviderCollection
     * Gets a collection of settings providers.
     */
    public $Providers;

    /**
     * @var \System\Configuration\SettingsPropertyValueCollection
     * Gets a collection of settings property values.
     */
    public $PropertyValues;

    /**
     * @var \System\Configuration\SettingsContext
     * Gets the associated settings context.
     */
    public $Context;

    /**
     * @var bool
     * Gets a value indicating whether access to the object is synchronized (thread safe).
     */
    public $IsSynchronized;

    /**
     * Initializes internal properties used by  object.
     * @param \System\Configuration\SettingsContext $context The settings context related to the settings properties.
     * @param \System\Configuration\SettingsPropertyCollection $properties The settings properties that will be accessible from the  instance.
     * @param \System\Configuration\SettingsProviderCollection $providers The initialized providers that should be used when loading and saving property values.
     * @return void
     */
    public function Initialize($context, $properties, $providers) {}

    /**
     * Stores the current values of the settings properties.
     * @return void
     */
    public function Save() {}

    /**
     * Provides a  class that is synchronized (thread safe).
     * @param \System\Configuration\SettingsBase $settingsBase The class used to support user property settings.
     * @return \System\Configuration\SettingsBase A  class that is synchronized.
     */
    public static function Synchronized($settingsBase) {}

}
