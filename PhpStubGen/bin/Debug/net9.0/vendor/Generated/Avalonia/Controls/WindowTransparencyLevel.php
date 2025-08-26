<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.WindowTransparencyLevel
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class WindowTransparencyLevel extends \System\ValueType
{
    /**
     * @var \Avalonia\Controls\WindowTransparencyLevel
     * The window background is Black where nothing is drawn in the window.
     */
    public static $None;

    /**
     * @var \Avalonia\Controls\WindowTransparencyLevel
     * The window background is Transparent where nothing is drawn in the window.
     */
    public static $Transparent;

    /**
     * @var \Avalonia\Controls\WindowTransparencyLevel
     * The window background is a blur-behind where nothing is drawn in the window.
     */
    public static $Blur;

    /**
     * @var \Avalonia\Controls\WindowTransparencyLevel
     * The window background is a blur-behind with a high blur radius. This level may fallback to Blur.
     */
    public static $AcrylicBlur;

    /**
     * @var \Avalonia\Controls\WindowTransparencyLevel
     * The window background is based on desktop wallpaper tint with a blur. This will only work on Windows 11
     */
    public static $Mica;

    /**
     * @method bool Equals(\Avalonia\Controls\WindowTransparencyLevel $other)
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

}
