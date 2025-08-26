<?php
declare(strict_types=1);

namespace Avalonia\Platform;

/**
 * Stub generated from .NET type Avalonia.Platform.IScreenImpl
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface IScreenImpl
{
    /**
     * @property int $ScreenCount
     * @property \System\Action $Changed
     */
    /**
     * @param \Avalonia\Platform\IWindowBaseImpl $window
     * @return \Avalonia\Platform\Screen
     */
    public function ScreenFromWindow($window);

    /**
     * @param \Avalonia\Platform\ITopLevelImpl $topLevel
     * @return \Avalonia\Platform\Screen
     */
    public function ScreenFromTopLevel($topLevel);

    /**
     * @param \Avalonia\PixelPoint $point
     * @return \Avalonia\Platform\Screen
     */
    public function ScreenFromPoint($point);

    /**
     * @param \Avalonia\PixelRect $rect
     * @return \Avalonia\Platform\Screen
     */
    public function ScreenFromRect($rect);

}
