<?php
declare(strict_types=1);

namespace Avalonia\Platform;

/**
 * Stub generated from .NET type Avalonia.Platform.IWindowImpl
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines a platform-specific window implementation.
 */
interface IWindowImpl extends \Avalonia\Platform\IWindowBaseImpl
{
    /**
     * @property \Avalonia\Controls\WindowState $WindowState Gets or sets the minimized/maximized state of the window.
     * @property \System\Action $GotInputWhenDisabled Called when a disabled window received input. Can be used to activate child windows.
     * @property bool $IsClientAreaExtendedToDecorations Gets a value to indicate if the platform was able to extend client area to non-client area.
     * @property bool $NeedsManagedDecorations Gets a flag that indicates if Managed decorations i.e. caption buttons are required. This property is used when  is set.
     * @property \Avalonia\Thickness $ExtendedMargins Gets a thickness that describes the amount each side of the non-client area extends into the client area. It includes the titlebar.
     * @property \Avalonia\Thickness $OffScreenMargin Gets a thickness that describes the margin around the window that is offscreen. This may happen when a window is maximized and  is set.
     */
    /**
     * Sets the title of the window.
     * @param string $title The title.
     * @return void
     */
    public function SetTitle($title);

    /**
     * Sets the parent of the window.
     * @param \Avalonia\Platform\IWindowImpl $parent The parent .
     * @return void
     */
    public function SetParent($parent);

    /**
     * Disables the window for example when a modal dialog is open.
     * @param bool $enable true if the window is enabled, or false if it is disabled.
     * @return void
     */
    public function SetEnabled($enable);

    /**
     * Enables or disables system window decorations (title bar, buttons, etc)
     * @param \Avalonia\Controls\SystemDecorations $enabled
     * @return void
     */
    public function SetSystemDecorations($enabled);

    /**
     * Sets the icon of this window.
     * @param \Avalonia\Platform\IWindowIconImpl $icon
     * @return void
     */
    public function SetIcon($icon);

    /**
     * Enables or disables the taskbar icon
     * @param bool $value
     * @return void
     */
    public function ShowTaskbarIcon($value);

    /**
     * Enables or disables resizing of the window
     * @param bool $value
     * @return void
     */
    public function CanResize($value);

    /**
     * Enables or disables minimizing the window.
     * @param bool $value
     * @return void
     */
    public function SetCanMinimize($value);

    /**
     * Enables or disables maximizing the window.
     * @param bool $value
     * @return void
     */
    public function SetCanMaximize($value);

    /**
     * Starts moving a window with left button being held. Should be called from left mouse button press event handler.
     * @param \Avalonia\Input\PointerPressedEventArgs $e
     * @return void
     */
    public function BeginMoveDrag($e);

    /**
     * Starts resizing a window. This function is used if an application has window resizing controls. Should be called from left mouse button press event handler
     * @param \Avalonia\Controls\WindowEdge $edge
     * @param \Avalonia\Input\PointerPressedEventArgs $e
     * @return void
     */
    public function BeginResizeDrag($edge, $e);

    /**
     * Sets the client size of the top level.
     * @param \Avalonia\Size $clientSize The new client size.
     * @param \Avalonia\Controls\WindowResizeReason $reason The reason for the resize.
     * @return void
     */
    public function Resize($clientSize, $reason = null);

    /**
     * Sets the client size of the top level.
     * @param \Avalonia\PixelPoint $point
     * @return void
     */
    public function Move($point);

    /**
     * Minimum width of the window.
     * @param \Avalonia\Size $minSize
     * @param \Avalonia\Size $maxSize
     * @return void
     */
    public function SetMinMaxSize($minSize, $maxSize);

    /**
     * Sets if the ClientArea is extended into the non-client area.
     * @param bool $extendIntoClientAreaHint true to enable, false to disable
     * @return void
     */
    public function SetExtendClientAreaToDecorationsHint($extendIntoClientAreaHint);

    /**
     * Sets hints that configure how the client area extends.
     * @param \Avalonia\Platform\ExtendClientAreaChromeHints $hints
     * @return void
     */
    public function SetExtendClientAreaChromeHints($hints);

    /**
     * Sets how big the non-client titlebar area should be.
     * @param float $titleBarHeight -1 for platform default, otherwise the height in DIPs.
     * @return void
     */
    public function SetExtendClientAreaTitleBarHeightHint($titleBarHeight);

}
