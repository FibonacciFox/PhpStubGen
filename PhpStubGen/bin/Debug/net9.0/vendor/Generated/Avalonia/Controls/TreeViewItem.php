<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.TreeViewItem
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * An item in a .
 */
class TreeViewItem extends \Avalonia\Controls\Primitives\HeaderedItemsControl implements \Avalonia\Controls\ISelectable
{
    /**
     * @var bool
     * Gets or sets a value indicating whether the item is expanded to show its children.
     */
    public $IsExpanded;

    /**
     * @var bool
     * Gets or sets the selection state of the item.
     */
    public $IsSelected;

    /**
     * @var int
     * Gets the level/indentation of the item.
     */
    public $Level;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs after the  has expanded to show its children.
     * Use: $hook = $this->Expanded->add(callable $callback);
     */
    public $Expanded;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs after the  has collapsed to hide its children.
     * Use: $hook = $this->Collapsed->add(callable $callback);
     */
    public $Collapsed;

    /**
     * @return bool
     */
    public function get_IsSelected() {}

    /**
     * @param bool $value
     * @return void
     */
    public function set_IsSelected($value) {}

}
