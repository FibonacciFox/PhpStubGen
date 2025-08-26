<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.ItemsSourceView
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a standardized view of the supported interactions between an items collection and an items control.
 */
class ItemsSourceView implements \System\Collections\IList, \System\Collections\Specialized\INotifyCollectionChanged, \Avalonia\Controls\Utils\ICollectionChangedListener
{
    /**
     * @var \Avalonia\Controls\ItemsSourceView
     * Gets an empty
     */
    public static $Empty;

    /**
     * @var int
     * Gets the number of items in the collection.
     */
    public $Count;

    /**
     * @var \System\Collections\IList
     * Gets the source collection.
     */
    public $Source;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when the collection has changed to indicate the reason for the change and which items changed.
     * Use: $hook = $this->CollectionChanged->add(callable $callback);
     */
    public $CollectionChanged;

    /**
     * Retrieves the item at the specified index.
     * @param int $index The index.
     * @return \System\Object The item.
     */
    public function GetAt($index) {}

    /**
     * @param \System\Object $item
     * @return bool
     */
    public function Contains($item) {}

    /**
     * @param \System\Object $item
     * @return int
     */
    public function IndexOf($item) {}

    /**
     * Gets or creates an  for the specified enumerable.
     * @param \System\Collections\IEnumerable $items The enumerable.
     * @return \Avalonia\Controls\ItemsSourceView
     */
    public static function GetOrCreate($items) {}

    /**
     * @param int $index
     * @return \System\Object
     */
    public function get_Item($index) {}

    /**
     * @param int $index
     * @param \System\Object $value
     * @return void
     */
    public function set_Item($index, $value) {}

    /**
     * @param \System\Object $value
     * @return int
     */
    public function Add($value) {}

    /**
     * @return void
     */
    public function Clear() {}

    /**
     * @return bool
     */
    public function get_IsReadOnly() {}

    /**
     * @return bool
     */
    public function get_IsFixedSize() {}

    /**
     * @param int $index
     * @param \System\Object $value
     * @return void
     */
    public function Insert($index, $value) {}

    /**
     * @param \System\Object $value
     * @return void
     */
    public function Remove($value) {}

    /**
     * @param int $index
     * @return void
     */
    public function RemoveAt($index) {}

    /**
     * @param \System\Collections\Specialized\NotifyCollectionChangedEventHandler $value
     * @return void
     */
    public function add_CollectionChanged($value) {}

    /**
     * @param \System\Collections\Specialized\NotifyCollectionChangedEventHandler $value
     * @return void
     */
    public function remove_CollectionChanged($value) {}

    /**
     * @param \System\Collections\Specialized\INotifyCollectionChanged $sender
     * @param \System\Collections\Specialized\NotifyCollectionChangedEventArgs $e
     * @return void
     */
    public function PreChanged($sender, $e) {}

    /**
     * @param \System\Collections\Specialized\INotifyCollectionChanged $sender
     * @param \System\Collections\Specialized\NotifyCollectionChangedEventArgs $e
     * @return void
     */
    public function Changed($sender, $e) {}

    /**
     * @param \System\Collections\Specialized\INotifyCollectionChanged $sender
     * @param \System\Collections\Specialized\NotifyCollectionChangedEventArgs $e
     * @return void
     */
    public function PostChanged($sender, $e) {}

}
