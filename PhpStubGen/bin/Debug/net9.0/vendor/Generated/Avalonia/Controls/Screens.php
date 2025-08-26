<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.Screens
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents all screens available on a device.
 */
class Screens
{
    /**
     * @var int
     * Gets the total number of screens available on the device.
     */
    public $ScreenCount;

    /**
     * @var \Avalonia\Platform\Screen
     * Gets the primary screen on the device.
     */
    public $Primary;

    /**
     * @var \Pchp\Core\ClrEvent
     * Event raised when any screen was changed.
     * Use: $hook = $this->Changed->add(callable $callback);
     */
    public $Changed;

    /**
     * @method \Avalonia\Platform\Screen ScreenFromWindow(\Avalonia\Platform\IWindowBaseImpl $window)
     */
    /**
     * Retrieves a Screen for the display that contains the rectangle.
     * @param \Avalonia\PixelRect $bounds Bounds that specifies the area for which to retrieve the display.
     * @return \Avalonia\Platform\Screen The .
     */
    public function ScreenFromBounds($bounds) {}

    /**
     * Retrieves a Screen for the display that contains the specified .
     * @param \Avalonia\Controls\WindowBase $window The window for which to retrieve the Screen.
     * @return \Avalonia\Platform\Screen The .
     */
    public function ScreenFromWindow($window) {}

    /**
     * Retrieves a Screen for the display that contains the specified .
     * @param \Avalonia\Controls\TopLevel $topLevel The top level for which to retrieve the Screen.
     * @return \Avalonia\Platform\Screen The .
     */
    public function ScreenFromTopLevel($topLevel) {}

    /**
     * Retrieves a Screen for the display that contains the specified point.
     * @param \Avalonia\PixelPoint $point A Point that specifies the location for which to retrieve a Screen.
     * @return \Avalonia\Platform\Screen The .
     */
    public function ScreenFromPoint($point) {}

    /**
     * Retrieves a Screen for the display that contains the specified .
     * @param \Avalonia\Visual $visual A Visual for which to retrieve a Screen.
     * @return \Avalonia\Platform\Screen The .
     */
    public function ScreenFromVisual($visual) {}

}
