<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.ItemCollection
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Holds the list of items that constitute the content of an .
 */
class ItemCollection extends \Avalonia\Controls\ItemsSourceView
{
    /**
     * @var bool
     */
    public $IsReadOnly;

    /**
     * Adds an item to the .
     * @param \System\Object $value The item to add to the collection.
     * @return int The position into which the new element was inserted, or -1 to indicate that the item was not inserted into the collection.
     */
    public function Add($value) {}

    /**
     * Clears the collection and releases the references on all items currently in the collection.
     * @return void
     */
    public function Clear() {}

    /**
     * Inserts an element into the collection at the specified index.
     * @param int $index The zero-based index at which to insert the item.
     * @param \System\Object $value The item to insert.
     * @return void
     */
    public function Insert($index, $value) {}

    /**
     * Removes the item at the specified index of the collection or view.
     * @param int $index The zero-based index of the item to remove.
     * @return void
     */
    public function RemoveAt($index) {}

    /**
     * Removes the specified item reference from the collection or view.
     * @param \System\Object $value The object to remove.
     * @return bool True if the item was removed; otherwise false.
     */
    public function Remove($value) {}

}
