<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.MenuItem
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A menu item control.
 */
class MenuItem extends \Avalonia\Controls\Primitives\HeaderedSelectingItemsControl implements \Avalonia\Controls\IMenuItem, \Avalonia\Controls\ISelectable, \Avalonia\Input\ICommandSource, \Avalonia\Input\IClickableControl, \Avalonia\Controls\IRadioButton
{
    /**
     * @var \System\Windows\Input\ICommand
     * Gets or sets the command associated with the menu item.
     */
    public $Command;

    /**
     * @var \Avalonia\Input\KeyGesture
     * Gets or sets an  associated with this control
     */
    public $HotKey;

    /**
     * @var \System\Object
     * Gets or sets the parameter to pass to the  property of a .
     */
    public $CommandParameter;

    /**
     * @var \System\Object
     * Gets or sets the icon that appears in a .
     */
    public $Icon;

    /**
     * @var \Avalonia\Input\KeyGesture
     * Gets or sets the input gesture that will be displayed in the menu item.
     */
    public $InputGesture;

    /**
     * @var bool
     * Gets or sets a value indicating whether the  is currently selected.
     */
    public $IsSelected;

    /**
     * @var bool
     * Gets or sets a value that indicates whether the submenu of the  is open.
     */
    public $IsSubMenuOpen;

    /**
     * @var bool
     * Gets or sets a value that indicates the submenu that this  is within should not close when this item is clicked.
     */
    public $StaysOpenOnClick;

    /**
     * @var \Avalonia\Controls\MenuItemToggleType
     */
    public $ToggleType;

    /**
     * @var bool
     */
    public $IsChecked;

    /**
     * @var string
     */
    public $GroupName;

    /**
     * @var bool
     * Gets or sets a value that indicates whether the  has a submenu.
     */
    public $HasSubMenu;

    /**
     * @var bool
     * Gets a value that indicates whether the  is a top-level main menu item.
     */
    public $IsTopLevel;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when a  without a submenu is clicked.
     * Use: $hook = $this->Click->add(callable $callback);
     */
    public $Click;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when the pointer enters a menu item.
     * Use: $hook = $this->PointerEnteredItem->add(callable $callback);
     */
    public $PointerEnteredItem;

    /**
     * @var \Pchp\Core\ClrEvent
     * Raised when the pointer leaves a menu item.
     * Use: $hook = $this->PointerExitedItem->add(callable $callback);
     */
    public $PointerExitedItem;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when a 's submenu is opened.
     * Use: $hook = $this->SubmenuOpened->add(callable $callback);
     */
    public $SubmenuOpened;

    /**
     * Opens the submenu.
     * @return void
     */
    public function Open() {}

    /**
     * Closes the submenu.
     * @return void
     */
    public function Close() {}

    /**
     * @return bool
     */
    public function get_HasSubMenu() {}

    /**
     * @return bool
     */
    public function get_IsPointerOverSubMenu() {}

    /**
     * @return bool
     */
    public function get_IsSubMenuOpen() {}

    /**
     * @param bool $value
     * @return void
     */
    public function set_IsSubMenuOpen($value) {}

    /**
     * @return bool
     */
    public function get_StaysOpenOnClick() {}

    /**
     * @param bool $value
     * @return void
     */
    public function set_StaysOpenOnClick($value) {}

    /**
     * @return bool
     */
    public function get_IsTopLevel() {}

    /**
     * @return \Avalonia\Controls\IMenuElement
     */
    public function get_Parent() {}

    /**
     * @return \Avalonia\Controls\MenuItemToggleType
     */
    public function get_ToggleType() {}

    /**
     * @return string
     */
    public function get_GroupName() {}

    /**
     * @return bool
     */
    public function get_IsChecked() {}

    /**
     * @param bool $value
     * @return void
     */
    public function set_IsChecked($value) {}

    /**
     * Raises a click event on the menu item.
     * @return void
     */
    public function RaiseClick() {}

    /**
     * @return bool
     */
    public function get_IsSelected() {}

    /**
     * @param bool $value
     * @return void
     */
    public function set_IsSelected($value) {}

    /**
     * @return \System\Windows\Input\ICommand
     */
    public function get_Command() {}

    /**
     * @return \System\Object
     */
    public function get_CommandParameter() {}

    /**
     * Called for the CanExecuteChanged event when changes are detected.
     * @param \System\Object $sender The event sender.
     * @param \System\EventArgs $e The event args.
     * @return void
     */
    public function CanExecuteChanged($sender, $e) {}

    /**
     * @return bool
     */
    public function get_IsEffectivelyEnabled() {}

}
