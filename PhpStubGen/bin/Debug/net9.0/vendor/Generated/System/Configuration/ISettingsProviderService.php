<?php
declare(strict_types=1);

namespace System\Configuration;

/**
 * Stub generated from .NET type System.Configuration.ISettingsProviderService
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides an interface for defining an alternate application settings provider.
 */
interface ISettingsProviderService
{
    /**
     * Returns the settings provider compatible with the specified settings property.
     * @param \System\Configuration\SettingsProperty $property The  that requires serialization.
     * @return \System\Configuration\SettingsProvider If found, the  that can persist the specified settings property; otherwise, .
     */
    public function GetSettingsProvider($property);

}
