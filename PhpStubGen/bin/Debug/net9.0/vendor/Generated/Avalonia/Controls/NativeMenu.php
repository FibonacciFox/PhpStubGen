<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.NativeMenu
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class NativeMenu extends \Avalonia\AvaloniaObject implements \Avalonia\Controls\INativeMenuExporterEventsImplBridge
{
    /**
     * @var \Avalonia\Controls\NativeMenuItem
     */
    public $Parent;

    /**
     * @var \Pchp\Core\ClrEvent
     * Raised when the menu requests an update.
     * Use: $hook = $this->NeedsUpdate->add(callable $callback);
     */
    public $NeedsUpdate;

    /**
     * @var \Pchp\Core\ClrEvent
     * Raised before the menu is opened.
     * Use: $hook = $this->Opening->add(callable $callback);
     */
    public $Opening;

    /**
     * @var \Pchp\Core\ClrEvent
     * Raised after the menu is closed.
     * Use: $hook = $this->Closed->add(callable $callback);
     */
    public $Closed;

    /**
     * @param \Avalonia\Controls\NativeMenuItemBase $item
     * @return void
     */
    public function Add($item) {}

    /**
     * @param \Avalonia\Controls\TopLevel $tl
     * @return bool
     */
    public static function GetIsNativeMenuExported($tl) {}

    /**
     * @param \Avalonia\AvaloniaObject $o
     * @param \Avalonia\Controls\NativeMenu $menu
     * @return void
     */
    public static function SetMenu($o, $menu) {}

    /**
     * @param \Avalonia\AvaloniaObject $o
     * @return \Avalonia\Controls\NativeMenu
     */
    public static function GetMenu($o) {}

    /**
     * @return void
     */
    public function RaiseNeedsUpdate() {}

    /**
     * @return void
     */
    public function RaiseOpening() {}

    /**
     * @return void
     */
    public function RaiseClosed() {}

}
