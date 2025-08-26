<?php
declare(strict_types=1);

namespace System\CodeDom;

/**
 * Stub generated from .NET type System.CodeDom.CodeTypeDeclarationCollection
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a collection of  objects.
 */
class CodeTypeDeclarationCollection extends \System\Collections\CollectionBase
{
    /**
     * @method void AddRange(\System\CodeDom\CodeTypeDeclarationCollection $value)
     */
    /**
     * Adds the specified  object to the collection.
     * @param \System\CodeDom\CodeTypeDeclaration $value The  object to add.
     * @return int The index at which the new element was inserted.
     */
    public function Add($value) {}

    /**
     * Copies the elements of the specified array to the end of the collection.
     * @param array $value An array of type  that contains the objects to add to the collection.
     * @return void
     */
    public function AddRange($value) {}

    /**
     * Gets a value that indicates whether the collection contains the specified  object.
     * @param \System\CodeDom\CodeTypeDeclaration $value The  object to search for in the collection.
     * @return bool if the collection contains the specified object; otherwise, .
     */
    public function Contains($value) {}

    /**
     * Copies the elements in the  object to a one-dimensional  instance, starting at the specified index.
     * @param array $array The one-dimensional  that is the destination of the values copied from the collection.
     * @param int $index The index of the array at which to begin inserting.
     * @return void
     */
    public function CopyTo($array, $index) {}

    /**
     * Gets the index of the specified  object in the , if it exists in the collection.
     * @param \System\CodeDom\CodeTypeDeclaration $value The  to locate in the collection.
     * @return int The index of the specified object, if it is found, in the collection; otherwise, -1.
     */
    public function IndexOf($value) {}

    /**
     * Inserts the specified  object into the collection at the specified index.
     * @param int $index The zero-based index where the specified object should be inserted.
     * @param \System\CodeDom\CodeTypeDeclaration $value The  object to insert.
     * @return void
     */
    public function Insert($index, $value) {}

    /**
     * Removes the specified  object from the collection.
     * @param \System\CodeDom\CodeTypeDeclaration $value The  to remove from the collection.
     * @return void
     */
    public function Remove($value) {}

}
