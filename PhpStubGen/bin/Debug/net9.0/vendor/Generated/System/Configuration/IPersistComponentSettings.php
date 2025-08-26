<?php
declare(strict_types=1);

namespace System\Configuration;

/**
 * Stub generated from .NET type System.Configuration.IPersistComponentSettings
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines standard functionality for controls or libraries that store and retrieve application settings.
 */
interface IPersistComponentSettings
{
    /**
     * @property bool $SaveSettings Gets or sets a value indicating whether the control should automatically persist its application settings properties.
     * @property string $SettingsKey Gets or sets the value of the application settings key for the current instance of the control.
     */
    /**
     * Reads the control's application settings into their corresponding properties and updates the control's state.
     * @return void
     */
    public function LoadComponentSettings();

    /**
     * Persists the control's application settings properties.
     * @return void
     */
    public function SaveComponentSettings();

    /**
     * Resets the control's application settings properties to their default values.
     * @return void
     */
    public function ResetComponentSettings();

}
