<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.ItemsControl
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Displays a collection of items.
 */
class ItemsControl extends \Avalonia\Controls\Primitives\TemplatedControl implements \Avalonia\LogicalTree\IChildIndexProvider
{
    /**
     * @var \Avalonia\Data\IBinding
     * Gets or sets the  to use for binding to the display member of each item.
     */
    public $DisplayMemberBinding;

    /**
     * @var \Avalonia\Controls\Generators\ItemContainerGenerator
     * Gets the  for the control.
     */
    public $ItemContainerGenerator;

    /**
     * @var \Avalonia\Controls\ItemCollection
     * Gets the items to display.
     */
    public $Items;

    /**
     * @var \Avalonia\Styling\ControlTheme
     * Gets or sets the  that is applied to the container element generated for each item.
     */
    public $ItemContainerTheme;

    /**
     * @var int
     * Gets the number of items being displayed by the .
     */
    public $ItemCount;

    /**
     * @var \System\Collections\IEnumerable
     * Gets or sets a collection used to generate the content of the .
     */
    public $ItemsSource;

    /**
     * @var \Avalonia\Controls\Templates\IDataTemplate
     * Gets or sets the data template used to display the items in the control.
     */
    public $ItemTemplate;

    /**
     * @var \Avalonia\Controls\Presenters\ItemsPresenter
     * Gets the items presenter control.
     */
    public $Presenter;

    /**
     * @var \Avalonia\Controls\Panel
     * Gets the  specified by .
     */
    public $ItemsPanelRoot;

    /**
     * @var \Avalonia\Controls\ItemsSourceView
     * Gets a read-only view of the items in the .
     */
    public $ItemsView;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs immediately before a container is prepared for use.
     * Use: $hook = $this->PreparingContainer->add(callable $callback);
     */
    public $PreparingContainer;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs each time a container is prepared for use.
     * Use: $hook = $this->ContainerPrepared->add(callable $callback);
     */
    public $ContainerPrepared;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs for each realized container when the index for the item it represents has changed.
     * Use: $hook = $this->ContainerIndexChanged->add(callable $callback);
     */
    public $ContainerIndexChanged;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs each time a container is cleared.
     * Use: $hook = $this->ContainerClearing->add(callable $callback);
     */
    public $ContainerClearing;

    /**
     * @method void ScrollIntoView(\System\Object $item)
     */
    /**
     * Returns the container for the item at the specified index.
     * @param int $index The index of the item to retrieve.
     * @return \Avalonia\Controls\Control The container for the item at the specified index within the item collection, if the item has a container; otherwise, null.
     */
    public function ContainerFromIndex($index) {}

    /**
     * Returns the container corresponding to the specified item.
     * @param \System\Object $item The item to retrieve the container for.
     * @return \Avalonia\Controls\Control A container that corresponds to the specified item, if the item has a container and exists in the collection; otherwise, null.
     */
    public function ContainerFromItem($item) {}

    /**
     * Returns the index to the item that has the specified, generated container.
     * @param \Avalonia\Controls\Control $container The generated container to retrieve the item index for.
     * @return int The index to the item that corresponds to the specified generated container, or -1 if is not found.
     */
    public function IndexFromContainer($container) {}

    /**
     * Returns the item that corresponds to the specified, generated container.
     * @param \Avalonia\Controls\Control $container The control that corresponds to the item to be returned.
     * @return \System\Object The contained item, or the container if it does not contain an item.
     */
    public function ItemFromContainer($container) {}

    /**
     * Scrolls the specified item into view.
     * @param int $index The index of the item.
     * @return void
     */
    public function ScrollIntoView($index) {}

    /**
     * Returns the  that owns the specified container control.
     * @param \Avalonia\Controls\Control $container The container.
     * @return \Avalonia\Controls\ItemsControl The owning  or null if the control is not an items container.
     */
    public static function ItemsControlFromItemContaner($container) {}

    /**
     * Returns the  that owns the specified container control.
     * @param \Avalonia\Controls\Control $container The container.
     * @return \Avalonia\Controls\ItemsControl The owning  or null if the control is not an items container.
     */
    public static function ItemsControlFromItemContainer($container) {}

    /**
     * Gets child's actual index in order of the original source.
     * @param \Avalonia\LogicalTree\ILogical $child Logical child.
     * @return int Index or -1 if child was not found.
     */
    public function GetChildIndex($child) {}

}
