<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.TreeView
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Displays a hierarchical tree of data.
 */
class TreeView extends \Avalonia\Controls\ItemsControl implements \Avalonia\Input\ICustomKeyboardNavigation
{
    /**
     * @var \Avalonia\Controls\Generators\TreeItemContainerGenerator
     * Gets the  for the tree view.
     */
    public $ItemContainerGenerator;

    /**
     * @var bool
     * Gets or sets a value indicating whether to automatically scroll to newly selected items.
     */
    public $AutoScrollToSelectedItem;

    /**
     * @var \Avalonia\Controls\SelectionMode
     * Gets or sets the selection mode.
     */
    public $SelectionMode;

    /**
     * @var \System\Object
     * Gets or sets the selected item.
     */
    public $SelectedItem;

    /**
     * @var \System\Collections\IList
     * Gets or sets the selected items.
     */
    public $SelectedItems;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when the control's selection changes.
     * Use: $hook = $this->SelectionChanged->add(callable $callback);
     */
    public $SelectionChanged;

    /**
     * Expands the specified  all descendent s.
     * @param \Avalonia\Controls\TreeViewItem $item The item to expand.
     * @return void
     */
    public function ExpandSubTree($item) {}

    /**
     * Collapse the specified  all descendent  s.
     * @param \Avalonia\Controls\TreeViewItem $item The item to collapse.
     * @return void
     */
    public function CollapseSubTree($item) {}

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

    /**
     * @param \System\Object $item
     * @return \Avalonia\Controls\Control
     */
    public function TreeContainerFromItem($item) {}

    /**
     * @param \Avalonia\Controls\Control $container
     * @return \System\Object
     */
    public function TreeItemFromContainer($container) {}

}
