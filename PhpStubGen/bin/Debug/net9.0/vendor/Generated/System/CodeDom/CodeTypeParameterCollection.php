<?php
declare(strict_types=1);

namespace System\CodeDom;

/**
 * Stub generated from .NET type System.CodeDom.CodeTypeParameterCollection
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a collection of  objects.
 */
class CodeTypeParameterCollection extends \System\Collections\CollectionBase
{
    /**
     * @method void Add(string $value)
     * @method void AddRange(\System\CodeDom\CodeTypeParameterCollection $value)
     */
    /**
     * Adds the specified  object to the collection.
     * @param \System\CodeDom\CodeTypeParameter $value The  to add.
     * @return int The zero-based index at which the new element was inserted.
     */
    public function Add($value) {}

    /**
     * Copies the elements of the specified  array to the end of the collection.
     * @param array $value An array of type  containing the objects to add to the collection.
     * @return void
     */
    public function AddRange($value) {}

    /**
     * Determines whether the collection contains the specified  object.
     * @param \System\CodeDom\CodeTypeParameter $value The  object to search for in the collection.
     * @return bool if the  object is contained in the collection; otherwise, .
     */
    public function Contains($value) {}

    /**
     * Copies the items in the collection to the specified one-dimensional  at the specified index.
     * @param array $array The one-dimensional  that is the destination of the values copied from the collection.
     * @param int $index The index of the array at which to begin inserting.
     * @return void
     */
    public function CopyTo($array, $index) {}

    /**
     * Gets the index in the collection of the specified  object, if it exists in the collection.
     * @param \System\CodeDom\CodeTypeParameter $value The  object to locate in the collection.
     * @return int The zero-based index of the specified  object in the collection if found; otherwise, -1.
     */
    public function IndexOf($value) {}

    /**
     * Inserts the specified  object into the collection at the specified index.
     * @param int $index The zero-based index at which to insert the item.
     * @param \System\CodeDom\CodeTypeParameter $value The  object to insert.
     * @return void
     */
    public function Insert($index, $value) {}

    /**
     * Removes the specified  object from the collection.
     * @param \System\CodeDom\CodeTypeParameter $value The  object to remove from the collection.
     * @return void
     */
    public function Remove($value) {}

}
