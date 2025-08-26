<?php
declare(strict_types=1);

namespace Avalonia\Win32\Input;

/**
 * Stub generated from .NET type Avalonia.Win32.Input.KeyInterop
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Contains methods used to translate a Windows virtual/physical key to an Avalonia .
 */
abstract class KeyInterop
{
    /**
     * Gets an Avalonia key from a Windows virtual-key and key data.
     * @param int $virtualKey The Windows virtual-key.
     * @param int $keyData The key data (in the same format as lParam for WM_KEYDOWN).
     * @return \Avalonia\Input\Key An Avalonia key, or  if none matched.
     */
    public static function KeyFromVirtualKey($virtualKey, $keyData) {}

    /**
     * Gets a Windows virtual-key from an Avalonia key.
     * @param \Avalonia\Input\Key $key The Avalonia key.
     * @return int A Windows virtual-key code, or 0 if none matched.
     */
    public static function VirtualKeyFromKey($key) {}

    /**
     * Gets a physical Avalonia key from a Windows virtual-key and key data.
     * @param int $virtualKey The Windows virtual-key.
     * @param int $keyData The key data (in the same format as lParam for WM_KEYDOWN).
     * @return \Avalonia\Input\PhysicalKey An Avalonia physical key, or  if none matched.
     */
    public static function PhysicalKeyFromVirtualKey($virtualKey, $keyData) {}

    /**
     * Gets a key symbol from a Windows virtual-key and key data.
     * @param int $virtualKey The Windows virtual-key.
     * @param int $keyData The key data (in the same format as lParam for WM_KEYDOWN).
     * @return string A key symbol, or null if none matched.
     */
    public static function GetKeySymbol($virtualKey, $keyData) {}

}
