<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.NativeMenuItem
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class NativeMenuItem extends \Avalonia\Controls\NativeMenuItemBase implements \Avalonia\Controls\INativeMenuItemExporterEventsImplBridge
{
    /**
     * @var \Avalonia\Controls\NativeMenu
     */
    public $Menu;

    /**
     * @var \Avalonia\Media\Imaging\Bitmap
     */
    public $Icon;

    /**
     * @var string
     */
    public $Header;

    /**
     * @var string
     * Gets or sets the tooltip associated with the menu item. This may not be supported by the native menu provider, but will be passed on to the non-native fallback menu item if used.
     */
    public $ToolTip;

    /**
     * @var \Avalonia\Input\KeyGesture
     */
    public $Gesture;

    /**
     * @var bool
     */
    public $IsChecked;

    /**
     * @var \Avalonia\Controls\NativeMenuItemToggleType
     */
    public $ToggleType;

    /**
     * @var bool
     */
    public $IsEnabled;

    /**
     * @var bool
     * Gets or sets a value indicating whether this menu item is visible.
     */
    public $IsVisible;

    /**
     * @var bool
     */
    public $HasClickHandlers;

    /**
     * @var \System\Windows\Input\ICommand
     */
    public $Command;

    /**
     * @var \System\Object
     */
    public $CommandParameter;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when a  is clicked.
     * Use: $hook = $this->Click->add(callable $callback);
     */
    public $Click;

    /**
     * @return void
     */
    public function RaiseClicked() {}

}
