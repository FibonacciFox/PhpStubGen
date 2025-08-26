<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.ListBox
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * An  in which individual items can be selected.
 */
class ListBox extends \Avalonia\Controls\Primitives\SelectingItemsControl
{
    /**
     * @var \Avalonia\Controls\Primitives\IScrollable
     * Gets the scroll information for the .
     */
    public $Scroll;

    /**
     * @var \System\Collections\IList
     */
    public $SelectedItems;

    /**
     * @var \Avalonia\Controls\Selection\ISelectionModel
     */
    public $Selection;

    /**
     * @var \Avalonia\Controls\SelectionMode
     * Gets or sets the selection mode.
     */
    public $SelectionMode;

    /**
     * Selects all items in the .
     * @return void
     */
    public function SelectAll() {}

    /**
     * Deselects all items in the .
     * @return void
     */
    public function UnselectAll() {}

}
