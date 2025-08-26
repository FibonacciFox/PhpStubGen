<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.TrayIcon
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class TrayIcon extends \Avalonia\AvaloniaObject implements \Avalonia\Controls\Platform\INativeMenuExporterProvider, \System\IDisposable
{
    /**
     * @var \System\Windows\Input\ICommand
     * Gets or sets the  property of a TrayIcon.
     */
    public $Command;

    /**
     * @var \System\Object
     * Gets or sets the parameter to pass to the  property of a .
     */
    public $CommandParameter;

    /**
     * @var \Avalonia\Controls\NativeMenu
     * Gets or sets the Menu of the TrayIcon.
     */
    public $Menu;

    /**
     * @var \Avalonia\Controls\WindowIcon
     * Gets or sets the icon of the TrayIcon.
     */
    public $Icon;

    /**
     * @var string
     * Gets or sets the tooltip text of the TrayIcon.
     */
    public $ToolTipText;

    /**
     * @var bool
     * Gets or sets the visibility of the TrayIcon.
     */
    public $IsVisible;

    /**
     * @var \Avalonia\Controls\Platform\INativeMenuExporter
     */
    public $NativeMenuExporter;

    /**
     * @var \Pchp\Core\ClrEvent
     * Raised when the TrayIcon is clicked. Note, this is only supported on Win32 and some Linux DEs, on OSX this event is not raised.
     * Use: $hook = $this->Clicked->add(callable $callback);
     */
    public $Clicked;

    /**
     * @param \Avalonia\Application $o
     * @param \Avalonia\Controls\TrayIcons $trayIcons
     * @return void
     */
    public static function SetIcons($o, $trayIcons) {}

    /**
     * @param \Avalonia\Application $o
     * @return \Avalonia\Controls\TrayIcons
     */
    public static function GetIcons($o) {}

    /**
     * Disposes the tray icon (removing it from the tray area).
     * @return void
     */
    public function Dispose() {}

    /**
     * @return \Avalonia\Controls\Platform\INativeMenuExporter
     */
    public function get_NativeMenuExporter() {}

}
