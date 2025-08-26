<?php
declare(strict_types=1);

namespace Avalonia\Controls\Generators;

/**
 * Stub generated from .NET type Avalonia.Controls.Generators.ItemContainerGenerator
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Generates containers for an .
 */
class ItemContainerGenerator
{
    /**
     * Creates a new container control.
     * @param \System\Object $item The item to display.
     * @param int $index The index of the item.
     * @param \System\Object $recycleKey The recycle key returned from
     * @return \Avalonia\Controls\Control The newly created container control.
     */
    public function CreateContainer($item, $index, $recycleKey) {}

    /**
     * Prepares the specified element as the container for the corresponding item.
     * @param \Avalonia\Controls\Control $container The element that's used to display the specified item.
     * @param \System\Object $item The item to display.
     * @param int $index The index of the item to display.
     * @return void
     */
    public function PrepareItemContainer($container, $item, $index) {}

    /**
     * Notifies the  that a container has been fully prepared to display an item.
     * @param \Avalonia\Controls\Control $container The container control.
     * @param \System\Object $item The item being displayed.
     * @param int $index The index of the item being displayed.
     * @return void
     */
    public function ItemContainerPrepared($container, $item, $index) {}

    /**
     * Called when the index for a container changes due to an insertion or removal in the items collection.
     * @param \Avalonia\Controls\Control $container The container whose index changed.
     * @param int $oldIndex The old index.
     * @param int $newIndex The new index.
     * @return void
     */
    public function ItemContainerIndexChanged($container, $oldIndex, $newIndex) {}

    /**
     * Undoes the effects of the  method.
     * @param \Avalonia\Controls\Control $container The container control.
     * @return void
     */
    public function ClearItemContainer($container) {}

    /**
     * @param int $index
     * @return \Avalonia\Controls\Control
     */
    public function ContainerFromIndex($index) {}

    /**
     * @param \Avalonia\Controls\Control $container
     * @return int
     */
    public function IndexFromContainer($container) {}

}
