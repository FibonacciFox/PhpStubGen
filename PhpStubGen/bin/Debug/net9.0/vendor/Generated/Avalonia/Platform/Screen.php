<?php
declare(strict_types=1);

namespace Avalonia\Platform;

/**
 * Stub generated from .NET type Avalonia.Platform.Screen
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a single display screen.
 */
class Screen
{
    /**
     * @var string
     * Gets the device name associated with a display.
     */
    public $DisplayName;

    /**
     * @var \Avalonia\Platform\ScreenOrientation
     * Gets the current orientation of a screen.
     */
    public $CurrentOrientation;

    /**
     * @var float
     * Gets the scaling factor applied to the screen by the operating system.
     */
    public $Scaling;

    /**
     * @var float
     */
    public $PixelDensity;

    /**
     * @var \Avalonia\PixelRect
     * Gets the overall pixel-size and position of the screen.
     */
    public $Bounds;

    /**
     * @var \Avalonia\PixelRect
     * Gets the actual working-area pixel-size of the screen.
     */
    public $WorkingArea;

    /**
     * @var bool
     * Gets a value indicating whether the screen is the primary one.
     */
    public $IsPrimary;

    /**
     * @var bool
     */
    public $Primary;

    /**
     * @method bool Equals(\Avalonia\Platform\Screen $other)
     */
    /**
     * Tries to get the platform handle for the Screen.
     * @return \Avalonia\Platform\IPlatformHandle An  describing the screen handle, or null if the handle could not be retrieved.
     */
    public function TryGetPlatformHandle() {}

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
     * @return string
     */
    public function ToString() {}

}
