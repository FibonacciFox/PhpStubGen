<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.Window
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A top-level window.
 */
class Window extends \Avalonia\Controls\WindowBase implements \Avalonia\Input\IFocusScope
{
    /**
     * @var \Avalonia\Platform\IWindowImpl
     * Gets the platform-specific window implementation.
     */
    public $PlatformImpl;

    /**
     * @var \Avalonia\Controls\SizeToContent
     * Gets or sets a value indicating how the window will size itself to fit its content.
     */
    public $SizeToContent;

    /**
     * @var string
     * Gets or sets the title of the window.
     */
    public $Title;

    /**
     * @var bool
     * Gets or sets if the ClientArea is Extended into the Window Decorations (chrome or border).
     */
    public $ExtendClientAreaToDecorationsHint;

    /**
     * @var \Avalonia\Platform\ExtendClientAreaChromeHints
     * Gets or Sets the  that control how the chrome looks when the client area is extended.
     */
    public $ExtendClientAreaChromeHints;

    /**
     * @var float
     * Gets or Sets the TitlebarHeightHint for when the client area is extended. A value of -1 will cause the titlebar to be auto sized to the OS default. Any other positive value will cause the titlebar to assume that height.
     */
    public $ExtendClientAreaTitleBarHeightHint;

    /**
     * @var bool
     * Gets if the ClientArea is Extended into the Window Decorations.
     */
    public $IsExtendedIntoWindowDecorations;

    /**
     * @var \Avalonia\Thickness
     * Gets the WindowDecorationMargin. This tells you the thickness around the window that is used by borders and the titlebar.
     */
    public $WindowDecorationMargin;

    /**
     * @var \Avalonia\Thickness
     * Gets the window margin that is hidden off the screen area. This is generally only the case on Windows when in Maximized where the window border is hidden off the screen. This Margin may be used to ensure user content doesnt overlap this space.
     */
    public $OffScreenMargin;

    /**
     * @var \Avalonia\Controls\SystemDecorations
     * Sets the system decorations (title bar, border, etc)
     */
    public $SystemDecorations;

    /**
     * @var bool
     * Gets or sets a value that indicates whether a window is activated when first shown.
     */
    public $ShowActivated;

    /**
     * @var bool
     * Enables or disables the taskbar icon
     */
    public $ShowInTaskbar;

    /**
     * @var \Avalonia\Controls\WindowClosingBehavior
     * Gets or sets a value indicating how the  event behaves in the presence of child windows.
     */
    public $ClosingBehavior;

    /**
     * @var \Avalonia\Controls\WindowState
     * Gets or sets the minimized/maximized state of the window.
     */
    public $WindowState;

    /**
     * @var bool
     * Enables or disables resizing of the window.
     */
    public $CanResize;

    /**
     * @var bool
     * Enables or disables minimizing the window.
     */
    public $CanMinimize;

    /**
     * @var bool
     * Enables or disables maximizing the window.
     */
    public $CanMaximize;

    /**
     * @var \Avalonia\Controls\WindowIcon
     * Gets or sets the icon of the window.
     */
    public $Icon;

    /**
     * @var \Avalonia\Controls\WindowStartupLocation
     * Gets or sets the startup location of the window.
     */
    public $WindowStartupLocation;

    /**
     * @var \Avalonia\PixelPoint
     * Gets or sets the window position in screen coordinates.
     */
    public $Position;

    /**
     * @var bool
     * Gets whether this window was opened as a dialog
     */
    public $IsDialog;

    /**
     * @var \Pchp\Core\ClrEvent
     * Fired before a window is closed.
     * Use: $hook = $this->Closing->add(callable $callback);
     */
    public $Closing;

    /**
     * @method void Close(\System\Object $dialogResult)
     * @method void Show(\Avalonia\Controls\Window $owner)
     */
    /**
     * Starts moving a window with left button being held. Should be called from left mouse button press event handler
     * @param \Avalonia\Input\PointerPressedEventArgs $e
     * @return void
     */
    public function BeginMoveDrag($e) {}

    /**
     * Starts resizing a window. This function is used if an application has window resizing controls. Should be called from left mouse button press event handler
     * @param \Avalonia\Controls\WindowEdge $edge
     * @param \Avalonia\Input\PointerPressedEventArgs $e
     * @return void
     */
    public function BeginResizeDrag($edge, $e) {}

    /**
     * Closes the window.
     * @return void
     */
    public function Close() {}

    /**
     * Hides the window but does not close it.
     * @return void
     */
    public function Hide() {}

    /**
     * Shows the window.
     * @return void
     */
    public function Show() {}

    /**
     * Shows the window as a dialog.
     * @param \Avalonia\Controls\Window $owner The dialog's owner window.
     * @return \System\Threading\Tasks\Task A task that can be used to track the lifetime of the dialog.
     */
    public function ShowDialog($owner) {}

    /**
     * Sorts the windows ascending by their Z order - the topmost window will be the last in the list.
     * @param array $windows
     * @return void
     */
    public static function SortWindowsByZOrder($windows) {}

}
