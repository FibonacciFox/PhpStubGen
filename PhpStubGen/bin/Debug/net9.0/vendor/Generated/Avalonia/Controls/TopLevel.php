<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.TopLevel
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Base class for top-level widgets.
 */
abstract class TopLevel extends \Avalonia\Controls\ContentControl implements \Avalonia\Layout\ILayoutRoot, \Avalonia\Rendering\IRenderRoot, \Avalonia\Input\ICloseable, \Avalonia\LogicalTree\ILogicalRoot, \Avalonia\Input\TextInput\ITextInputMethodRoot
{
    /**
     * @var \Avalonia\Size
     * Gets or sets the client size of the window.
     */
    public $ClientSize;

    /**
     * @var \Avalonia\Controls\WindowTransparencyLevel
     * Gets the achieved  that the platform was able to provide.
     */
    public $ActualTransparencyLevel;

    /**
     * @var \Avalonia\Media\IBrush
     * Gets or sets the  that transparency will blend with when transparency is not supported. By default this is a solid white brush.
     */
    public $TransparencyBackgroundFallback;

    /**
     * @var \Avalonia\Styling\ThemeVariant
     */
    public $RequestedThemeVariant;

    /**
     * @var \Avalonia\Platform\ITopLevelImpl
     * Gets the platform-specific window implementation.
     */
    public $PlatformImpl;

    /**
     * @var \Avalonia\Rendering\RendererDiagnostics
     * Gets a value indicating whether the renderer should draw specific diagnostics.
     */
    public $RendererDiagnostics;

    /**
     * @var float
     */
    public $RenderScaling;

    /**
     * @var \Avalonia\Platform\Storage\IStorageProvider
     * File System storage service used for file pickers and bookmarks.
     */
    public $StorageProvider;

    /**
     * @var \Avalonia\Controls\Platform\IInsetsManager
     */
    public $InsetsManager;

    /**
     * @var \Avalonia\Controls\Platform\IInputPane
     */
    public $InputPane;

    /**
     * @var \Avalonia\Platform\Storage\ILauncher
     */
    public $Launcher;

    /**
     * @var \Avalonia\Controls\Screens
     * Gets platform screens implementation.
     */
    public $Screens;

    /**
     * @var \Avalonia\Input\Platform\IClipboard
     * Gets the platform's clipboard implementation
     */
    public $Clipboard;

    /**
     * @var \Avalonia\Input\IFocusManager
     */
    public $FocusManager;

    /**
     * @var \Avalonia\Platform\IPlatformSettings
     */
    public $PlatformSettings;

    /**
     * @var \Pchp\Core\ClrEvent
     * Fired when the window is opened.
     * Use: $hook = $this->Opened->add(callable $callback);
     */
    public $Opened;

    /**
     * @var \Pchp\Core\ClrEvent
     * Fired when the window is closed.
     * Use: $hook = $this->Closed->add(callable $callback);
     */
    public $Closed;

    /**
     * @var \Pchp\Core\ClrEvent
     * Gets or sets a method called when the TopLevel's scaling changes.
     * Use: $hook = $this->ScalingChanged->add(callable $callback);
     */
    public $ScalingChanged;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when physical Back Button is pressed or a back navigation has been requested.
     * Use: $hook = $this->BackRequested->add(callable $callback);
     */
    public $BackRequested;

    /**
     * Trys to get the platform handle for the TopLevel-derived control.
     * @return \Avalonia\Platform\IPlatformHandle An  describing the window handle, or null if the handle could not be retrieved.
     */
    public function TryGetPlatformHandle() {}

    /**
     * Helper for setting the color of the platform's system bars.
     * @param \Avalonia\Controls\Control $control The main view attached to the toplevel, or the toplevel.
     * @param \Avalonia\Media\SolidColorBrush $color The color to set.
     * @return void
     */
    public static function SetSystemBarColor($control, $color) {}

    /**
     * Helper for getting the color of the platform's system bars.
     * @param \Avalonia\Controls\Control $control The main view attached to the toplevel, or the toplevel.
     * @return \Avalonia\Media\SolidColorBrush The current color of the platform's system bars.
     */
    public static function GetSystemBarColor($control) {}

    /**
     * Enabled or disables whenever TopLevel should automatically adjust paddings depending on the safe area.
     * @param \Avalonia\Controls\Control $control The main view attached to the toplevel, or the toplevel.
     * @param bool $value Value to be set.
     * @return void
     */
    public static function SetAutoSafeAreaPadding($control, $value) {}

    /**
     * Gets if auto safe area padding is enabled.
     * @param \Avalonia\Controls\Control $control The main view attached to the toplevel, or the toplevel.
     * @return bool
     */
    public static function GetAutoSafeAreaPadding($control) {}

    /**
     * Gets the  for which the given  is hosted in.
     * @param \Avalonia\Visual $visual The visual to query its TopLevel
     * @return \Avalonia\Controls\TopLevel The TopLevel
     */
    public static function GetTopLevel($visual) {}

    /**
     * @return \Avalonia\Size
     */
    public function get_ClientSize() {}

    /**
     * @return float
     */
    public function get_LayoutScaling() {}

    /**
     * @return \Avalonia\Rendering\IRenderer
     */
    public function get_Renderer() {}

    /**
     * @return \Avalonia\Rendering\IHitTester
     */
    public function get_HitTester() {}

    /**
     * @return float
     */
    public function get_RenderScaling() {}

    /**
     * Converts a point from screen to client coordinates.
     * @param \Avalonia\PixelPoint $point The point in screen device coordinates.
     * @return \Avalonia\Point The point in client coordinates.
     */
    public function PointToClient($point) {}

    /**
     * Converts a point from client to screen coordinates.
     * @param \Avalonia\Point $point The point in client coordinates.
     * @return \Avalonia\PixelPoint The point in screen device coordinates.
     */
    public function PointToScreen($point) {}

    /**
     * @param \System\EventHandler $value
     * @return void
     */
    public function add_Closed($value) {}

    /**
     * @param \System\EventHandler $value
     * @return void
     */
    public function remove_Closed($value) {}

    /**
     * @return \Avalonia\Input\TextInput\ITextInputMethodImpl
     */
    public function get_InputMethod() {}

}
