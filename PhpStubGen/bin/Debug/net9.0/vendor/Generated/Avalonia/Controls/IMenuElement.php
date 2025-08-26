<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.IMenuElement
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents an  or .
 */
interface IMenuElement extends \Avalonia\Input\IInputElement, \Avalonia\LogicalTree\ILogical
{
    /**
     * @property \Avalonia\Controls\IMenuItem $SelectedItem Gets or sets the currently selected submenu item.
     */
    /**
     * Opens the menu or menu item.
     * @return void
     */
    public function Open();

    /**
     * Closes the menu or menu item.
     * @return void
     */
    public function Close();

    /**
     * Moves the submenu selection in the specified direction.
     * @param \Avalonia\Input\NavigationDirection $direction The direction.
     * @param bool $wrap Whether to wrap after the first or last item.
     * @return bool True if the selection was moved; otherwise false.
     */
    public function MoveSelection($direction, $wrap);

}
