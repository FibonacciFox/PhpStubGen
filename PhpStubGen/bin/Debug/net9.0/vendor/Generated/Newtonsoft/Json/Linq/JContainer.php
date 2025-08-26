<?php
declare(strict_types=1);

namespace Newtonsoft\Json\Linq;

/**
 * Stub generated from .NET type Newtonsoft.Json.Linq.JContainer
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a token that can contain other tokens.
 */
abstract class JContainer extends \Newtonsoft\Json\Linq\JToken implements \System\ComponentModel\ITypedList, \System\ComponentModel\IBindingList, \System\Collections\Specialized\INotifyCollectionChanged
{
    /**
     * @var bool
     * Gets a value indicating whether this token has child tokens.
     */
    public $HasValues;

    /**
     * @var \Newtonsoft\Json\Linq\JToken
     * Get the first child token of this token.
     */
    public $First;

    /**
     * @var \Newtonsoft\Json\Linq\JToken
     * Get the last child token of this token.
     */
    public $Last;

    /**
     * @var int
     * Gets the count of child JSON tokens.
     */
    public $Count;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when the list changes or an item in the list changes.
     * Use: $hook = $this->ListChanged->add(callable $callback);
     */
    public $ListChanged;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs before an item is added to the collection.
     * Use: $hook = $this->AddingNew->add(callable $callback);
     */
    public $AddingNew;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when the items list of the collection has changed, or the collection is reset.
     * Use: $hook = $this->CollectionChanged->add(callable $callback);
     */
    public $CollectionChanged;

    /**
     * @method void Merge(\System\Object $content, \Newtonsoft\Json\Linq\JsonMergeSettings $settings)
     */
    /**
     * Adds the specified content as children of this .
     * @param \System\Object $content The content to be added.
     * @return void
     */
    public function Add($content) {}

    /**
     * Adds the specified content as the first children of this .
     * @param \System\Object $content The content to be added.
     * @return void
     */
    public function AddFirst($content) {}

    /**
     * Creates a  that can be used to add tokens to the .
     * @return \Newtonsoft\Json\JsonWriter A  that is ready to have content written to it.
     */
    public function CreateWriter() {}

    /**
     * Replaces the child nodes of this token with the specified content.
     * @param \System\Object $content The content.
     * @return void
     */
    public function ReplaceAll($content) {}

    /**
     * Removes the child nodes from this token.
     * @return void
     */
    public function RemoveAll() {}

    /**
     * Merge the specified content into this .
     * @param \System\Object $content The content to be merged.
     * @return void
     */
    public function Merge($content) {}

    /**
     * @param array $listAccessors
     * @return string
     */
    public function GetListName($listAccessors) {}

    /**
     * @param array $listAccessors
     * @return \System\ComponentModel\PropertyDescriptorCollection
     */
    public function GetItemProperties($listAccessors) {}

    /**
     * @return bool
     */
    public function get_AllowNew() {}

    /**
     * @return \System\Object
     */
    public function AddNew() {}

    /**
     * @return bool
     */
    public function get_AllowEdit() {}

    /**
     * @return bool
     */
    public function get_AllowRemove() {}

    /**
     * @return bool
     */
    public function get_SupportsChangeNotification() {}

    /**
     * @return bool
     */
    public function get_SupportsSearching() {}

    /**
     * @return bool
     */
    public function get_SupportsSorting() {}

    /**
     * @return bool
     */
    public function get_IsSorted() {}

    /**
     * @return \System\ComponentModel\PropertyDescriptor
     */
    public function get_SortProperty() {}

    /**
     * @return \System\ComponentModel\ListSortDirection
     */
    public function get_SortDirection() {}

    /**
     * @param \System\ComponentModel\ListChangedEventHandler $value
     * @return void
     */
    public function add_ListChanged($value) {}

    /**
     * @param \System\ComponentModel\ListChangedEventHandler $value
     * @return void
     */
    public function remove_ListChanged($value) {}

    /**
     * @param \System\ComponentModel\PropertyDescriptor $property
     * @return void
     */
    public function AddIndex($property) {}

    /**
     * @param \System\ComponentModel\PropertyDescriptor $property
     * @param \System\ComponentModel\ListSortDirection $direction
     * @return void
     */
    public function ApplySort($property, $direction) {}

    /**
     * @param \System\ComponentModel\PropertyDescriptor $property
     * @param \System\Object $key
     * @return int
     */
    public function Find($property, $key) {}

    /**
     * @param \System\ComponentModel\PropertyDescriptor $property
     * @return void
     */
    public function RemoveIndex($property) {}

    /**
     * @return void
     */
    public function RemoveSort() {}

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

}
