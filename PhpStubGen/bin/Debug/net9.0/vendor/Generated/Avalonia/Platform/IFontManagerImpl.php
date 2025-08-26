<?php
declare(strict_types=1);

namespace Avalonia\Platform;

/**
 * Stub generated from .NET type Avalonia.Platform.IFontManagerImpl
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface IFontManagerImpl
{
    /**
     * Gets the system's default font family's name.
     * @return string
     */
    public function GetDefaultFontFamilyName();

    /**
     * Get all installed fonts in the system. If true the font collection is updated.
     * @param bool $checkForUpdates
     * @return array
     */
    public function GetInstalledFontFamilyNames($checkForUpdates = null);

}
