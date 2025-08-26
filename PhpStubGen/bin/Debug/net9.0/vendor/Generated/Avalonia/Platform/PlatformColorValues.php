<?php
declare(strict_types=1);

namespace Avalonia\Platform;

/**
 * Stub generated from .NET type Avalonia.Platform.PlatformColorValues
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Information about current system color values, including information about dark mode and accent colors.
 */
class PlatformColorValues
{
    /**
     * @var \Avalonia\Platform\PlatformThemeVariant
     * System theme variant or mode.
     */
    public $ThemeVariant;

    /**
     * @var \Avalonia\Platform\ColorContrastPreference
     * System high contrast preference.
     */
    public $ContrastPreference;

    /**
     * @var \Avalonia\Media\Color
     * Primary system accent color.
     */
    public $AccentColor1;

    /**
     * @var \Avalonia\Media\Color
     * Secondary system accent color. On some platforms can return the same value as .
     */
    public $AccentColor2;

    /**
     * @var \Avalonia\Media\Color
     * Tertiary system accent color. On some platforms can return the same value as .
     */
    public $AccentColor3;

    /**
     * @method bool Equals(\Avalonia\Platform\PlatformColorValues $other)
     */
    /**
     * @return string
     */
    public function ToString() {}

    /**
     * @return int
     */
    public function GetHashCode() {}

    /**
     * @param \System\Object $obj
     * @return bool
     */
    public function Equals($obj) {}

    /**
     * @return \Avalonia\Platform\PlatformColorValues
     */
    public function _Clone__() {}

}
