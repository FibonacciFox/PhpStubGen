<?php
declare(strict_types=1);

namespace System\CodeDom;

/**
 * Stub generated from .NET type System.CodeDom.CodeDirectiveCollection
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a collection of  objects.
 */
class CodeDirectiveCollection extends \System\Collections\CollectionBase
{
    /**
     * @method void AddRange(\System\CodeDom\CodeDirectiveCollection $value)
     */
    /**
     * Adds the specified  object to the collection.
     * @param \System\CodeDom\CodeDirective $value The  object to add.
     * @return int The index position at which the new element was inserted.
     */
    public function Add($value) {}

    /**
     * Adds an array of  objects to the end of the collection.
     * @param array $value An array of  objects to add to the collection.
     * @return void
     */
    public function AddRange($value) {}

    /**
     * Gets a value indicating whether the collection contains the specified  object.
     * @param \System\CodeDom\CodeDirective $value The  object to search for in the collection.
     * @return bool if the collection contains the specified object; otherwise, .
     */
    public function Contains($value) {}

    /**
     * Copies the contents of the collection to a one-dimensional array beginning at the specified index.
     * @param array $array An array of type  that is the destination of the values copied from the collection.
     * @param int $index The index in the array at which to begin inserting collection objects.
     * @return void
     */
    public function CopyTo($array, $index) {}

    /**
     * Gets the index in the collection of the specified  object, if it exists in the collection.
     * @param \System\CodeDom\CodeDirective $value The  object to locate in the collection.
     * @return int The index position in the collection of the specified object, if found; otherwise, -1.
     */
    public function IndexOf($value) {}

    /**
     * Inserts the specified  object into the collection at the specified index.
     * @param int $index The zero-based index position where the specified object should be inserted.
     * @param \System\CodeDom\CodeDirective $value The  object to insert.
     * @return void
     */
    public function Insert($index, $value) {}

    /**
     * Removes the specified  object from the collection.
     * @param \System\CodeDom\CodeDirective $value The  object to remove from the collection.
     * @return void
     */
    public function Remove($value) {}

}
