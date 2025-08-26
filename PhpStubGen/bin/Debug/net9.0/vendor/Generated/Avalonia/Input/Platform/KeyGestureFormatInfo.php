<?php
declare(strict_types=1);

namespace Avalonia\Input\Platform;

/**
 * Stub generated from .NET type Avalonia.Input.Platform.KeyGestureFormatInfo
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides platform specific formatting information for the KeyGesture class
 */
class KeyGestureFormatInfo implements \System\IFormatProvider
{
    /**
     * @var \Avalonia\Input\Platform\KeyGestureFormatInfo
     * The Invariant format.  Only uses strings straight from the appropriate Enums.
     */
    public static $Invariant;

    /**
     * @var string
     * The string used to represent Meta on the appropriate platform.  Defaults to "Cmd".
     */
    public $Meta;

    /**
     * @var string
     * The string used to represent Ctrl on the appropriate platform.  Defaults to "Ctrl".
     */
    public $Ctrl;

    /**
     * @var string
     * The string used to represent Alt on the appropriate platform.  Defaults to "Alt".
     */
    public $Alt;

    /**
     * @var string
     * The string used to represent Shift on the appropriate platform.  Defaults to "Shift".
     */
    public $Shift;

    /**
     * @param \System\Type $formatType
     * @return \System\Object
     */
    public function GetFormat($formatType) {}

    /**
     * Gets the most appropriate KeyGestureFormatInfo for the IFormatProvider requested.  This will be, in order: 1. The provided IFormatProvider as a KeyGestureFormatInfo 2. The currently registered platform specific KeyGestureFormatInfo, if present. 3. The Invariant otherwise.
     * @param \System\IFormatProvider $formatProvider The IFormatProvider to get a KeyGestureFormatInfo for.
     * @return \Avalonia\Input\Platform\KeyGestureFormatInfo
     */
    public static function GetInstance($formatProvider) {}

    /**
     * Checks the platformKeyOverrides and s_commonKeyOverrides Dictionaries, in order, for the appropriate string to represent the given Key on this platform. NOTE: If platformKeyOverrides is null, this is assumed to be the Invariant and the Dictionaries are not checked. The plain Enum string is returned instead.
     * @param \Avalonia\Input\Key $key The Key to format.
     * @return string The appropriate platform specific or common override if present, key.ToString() if not or this is the Invariant.
     */
    public function FormatKey($key) {}

}
