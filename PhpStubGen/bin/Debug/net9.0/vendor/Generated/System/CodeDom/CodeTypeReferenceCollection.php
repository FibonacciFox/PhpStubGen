<?php
declare(strict_types=1);

namespace System\CodeDom;

/**
 * Stub generated from .NET type System.CodeDom.CodeTypeReferenceCollection
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a collection of  objects.
 */
class CodeTypeReferenceCollection extends \System\Collections\CollectionBase
{
    /**
     * @method void Add(string $value)
     * @method void Add(\System\Type $value)
     * @method void AddRange(\System\CodeDom\CodeTypeReferenceCollection $value)
     */
    /**
     * Adds the specified  to the collection.
     * @param \System\CodeDom\CodeTypeReference $value The  to add.
     * @return int The index at which the new element was inserted.
     */
    public function Add($value) {}

    /**
     * Copies the elements of the specified  array to the end of the collection.
     * @param array $value An array of type  containing the objects to add to the collection.
     * @return void
     */
    public function AddRange($value) {}

    /**
     * Gets a value indicating whether the collection contains the specified .
     * @param \System\CodeDom\CodeTypeReference $value The  to search for in the collection.
     * @return bool if the  is contained in the collection; otherwise, .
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
     * Gets the index in the collection of the specified , if it exists in the collection.
     * @param \System\CodeDom\CodeTypeReference $value The  to locate in the collection.
     * @return int The index of the specified  in the collection if found; otherwise, -1.
     */
    public function IndexOf($value) {}

    /**
     * Inserts a  into the collection at the specified index.
     * @param int $index The zero-based index where the item should be inserted.
     * @param \System\CodeDom\CodeTypeReference $value The  to insert.
     * @return void
     */
    public function Insert($index, $value) {}

    /**
     * Removes the specified  from the collection.
     * @param \System\CodeDom\CodeTypeReference $value The  to remove from the collection.
     * @return void
     */
    public function Remove($value) {}

}
