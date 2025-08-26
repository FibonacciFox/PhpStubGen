<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.IMenuItem
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a .
 */
interface IMenuItem extends \Avalonia\Controls\IMenuElement
{
    /**
     * @property bool $HasSubMenu Gets or sets a value that indicates whether the item has a submenu.
     * @property bool $IsPointerOverSubMenu Gets a value indicating whether the mouse is currently over the menu item's submenu.
     * @property bool $IsSubMenuOpen Gets or sets a value that indicates whether the submenu of the  is open.
     * @property bool $StaysOpenOnClick Gets or sets a value that indicates the submenu that this  is within should not close when this item is clicked.
     * @property bool $IsTopLevel Gets a value that indicates whether the  is a top-level main menu item.
     * @property \Avalonia\Controls\IMenuElement $Parent Gets the parent .
     * @property \Avalonia\Controls\MenuItemToggleType $ToggleType Gets toggle type of the menu item.
     * @property string $GroupName Gets menu item group name when  is .
     * @property bool $IsChecked Gets or sets if menu item is checked when  is or .
     */
    /**
     * Raises a click event on the menu item.
     * @return void
     */
    public function RaiseClick();

}
