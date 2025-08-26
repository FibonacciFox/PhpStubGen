<?php
declare(strict_types=1);

namespace Avalonia\Input;

/**
 * Stub generated from .NET type Avalonia.Input.PhysicalKeyExtensions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Contains extension methods related to .
 */
abstract class PhysicalKeyExtensions
{
    /**
     * Maps a physical key to a corresponding key, if possible, on a QWERTY keyboard.
     * @param \Avalonia\Input\PhysicalKey $physicalKey the physical key to map.
     * @return \Avalonia\Input\Key The key corresponding to , or .
     */
    public static function ToQwertyKey($physicalKey) {}

    /**
     * Maps a physical key to a corresponding key symbol, if possible, on a QWERTY keyboard.
     * @param \Avalonia\Input\PhysicalKey $physicalKey the physical key to map.
     * @param bool $useShiftModifier Indicates whether the Shift key is considered pressed.
     * @return string The key corresponding to , or .
     */
    public static function ToQwertyKeySymbol($physicalKey, $useShiftModifier = null) {}

}
