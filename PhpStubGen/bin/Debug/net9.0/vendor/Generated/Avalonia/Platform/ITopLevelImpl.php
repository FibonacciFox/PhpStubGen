<?php
declare(strict_types=1);

namespace Avalonia\Platform;

/**
 * Stub generated from .NET type Avalonia.Platform.ITopLevelImpl
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines a platform-specific top-level window implementation.
 */
interface ITopLevelImpl extends \Avalonia\Platform\IOptionalFeatureProvider, \System\IDisposable
{
    /**
     * @property float $DesktopScaling Gets the scaling factor for Window positioning and sizing.
     * @property \Avalonia\Platform\IPlatformHandle $Handle Get the platform handle.
     * @property \Avalonia\Size $ClientSize Gets the client size of the toplevel.
     * @property float $RenderScaling Gets the scaling factor for the toplevel. This is used for rendering.
     * @property \Avalonia\Rendering\Composition\Compositor $Compositor Gets the compositor that's compatible with the toplevel
     * @property \System\Action $Closed Gets or sets a method called when the underlying implementation is destroyed.
     * @property \System\Action $LostFocus Gets or sets a method called when the input focus is lost.
     * @property \Avalonia\Controls\WindowTransparencyLevel $TransparencyLevel Gets the current  of the TopLevel.
     * @property \Avalonia\Controls\AcrylicPlatformCompensationLevels $AcrylicCompensationLevels Gets the  for the platform.
     */
    /**
     * Sets the  for the toplevel.
     * @param \Avalonia\Input\IInputRoot $inputRoot
     * @return void
     */
    public function SetInputRoot($inputRoot);

    /**
     * Converts a point from screen to client coordinates.
     * @param \Avalonia\PixelPoint $point The point in screen coordinates.
     * @return \Avalonia\Point The point in client coordinates.
     */
    public function PointToClient($point);

    /**
     * Converts a point from client to screen coordinates.
     * @param \Avalonia\Point $point The point in client coordinates.
     * @return \Avalonia\PixelPoint The point in screen coordinates.
     */
    public function PointToScreen($point);

    /**
     * Sets the cursor associated with the toplevel.
     * @param \Avalonia\Platform\ICursorImpl $cursor The cursor. Use null for default cursor
     * @return void
     */
    public function SetCursor($cursor);

    /**
     * @return \Avalonia\Platform\IPopupImpl
     */
    public function CreatePopup();

    /**
     * Sets the  on the frame if it should be dark or light. Also applies for the mobile status bar.
     * @param \Avalonia\Platform\PlatformThemeVariant $themeVariant
     * @return void
     */
    public function SetFrameThemeVariant($themeVariant);

}
