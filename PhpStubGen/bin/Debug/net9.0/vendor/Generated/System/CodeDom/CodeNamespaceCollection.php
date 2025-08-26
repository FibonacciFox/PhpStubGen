<?php
declare(strict_types=1);

namespace System\CodeDom;

/**
 * Stub generated from .NET type System.CodeDom.CodeNamespaceCollection
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a collection of  objects.
 */
class CodeNamespaceCollection extends \System\Collections\CollectionBase
{
    /**
     * @method void AddRange(\System\CodeDom\CodeNamespaceCollection $value)
     */
    /**
     * Adds the specified  object to the collection.
     * @param \System\CodeDom\CodeNamespace $value The  to add.
     * @return int The index at which the new element was inserted.
     */
    public function Add($value) {}

    /**
     * Copies the elements of the specified  array to the end of the collection.
     * @param array $value An array of type  that contains the objects to add to the collection.
     * @return void
     */
    public function AddRange($value) {}

    /**
     * Gets a value that indicates whether the collection contains the specified  object.
     * @param \System\CodeDom\CodeNamespace $value The  to search for in the collection.
     * @return bool if the  is contained in the collection; otherwise, .
     */
    public function Contains($value) {}

    /**
     * Copies the collection objects to a one-dimensional  instance, starting at the specified index.
     * @param array $array The one-dimensional  that is the destination of the values copied from the collection.
     * @param int $index The index of the array at which to begin inserting.
     * @return void
     */
    public function CopyTo($array, $index) {}

    /**
     * Gets the index of the specified  object in the , if it exists in the collection.
     * @param \System\CodeDom\CodeNamespace $value The  to locate.
     * @return int The index of the specified , if it is found, in the collection; otherwise, -1.
     */
    public function IndexOf($value) {}

    /**
     * Inserts the specified  object into the collection at the specified index.
     * @param int $index The zero-based index where the new item should be inserted.
     * @param \System\CodeDom\CodeNamespace $value The  to insert.
     * @return void
     */
    public function Insert($index, $value) {}

    /**
     * Removes the specified  object from the collection.
     * @param \System\CodeDom\CodeNamespace $value The  to remove from the collection.
     * @return void
     */
    public function Remove($value) {}

}
