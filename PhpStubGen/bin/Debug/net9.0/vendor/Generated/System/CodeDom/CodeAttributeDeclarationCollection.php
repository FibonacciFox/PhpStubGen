<?php
declare(strict_types=1);

namespace System\CodeDom;

/**
 * Stub generated from .NET type System.CodeDom.CodeAttributeDeclarationCollection
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a collection of  objects.
 */
class CodeAttributeDeclarationCollection extends \System\Collections\CollectionBase
{
    /**
     * @method void AddRange(\System\CodeDom\CodeAttributeDeclarationCollection $value)
     */
    /**
     * Adds a  object with the specified value to the collection.
     * @param \System\CodeDom\CodeAttributeDeclaration $value The  object to add.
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
     * Gets or sets a value that indicates whether the collection contains the specified  object.
     * @param \System\CodeDom\CodeAttributeDeclaration $value The  object to locate.
     * @return bool if the collection contains the specified object; otherwise, .
     */
    public function Contains($value) {}

    /**
     * Copies the collection objects to a one-dimensional  instance beginning at the specified index.
     * @param array $array The one-dimensional  that is the destination of the values copied from the collection.
     * @param int $index The index of the array at which to begin inserting.
     * @return void
     */
    public function CopyTo($array, $index) {}

    /**
     * Gets the index of the specified  object in the collection, if it exists in the collection.
     * @param \System\CodeDom\CodeAttributeDeclaration $value The  object to locate in the collection.
     * @return int The index in the collection of the specified object, if found; otherwise, -1.
     */
    public function IndexOf($value) {}

    /**
     * Inserts the specified  object into the collection at the specified index.
     * @param int $index The zero-based index where the specified object should be inserted.
     * @param \System\CodeDom\CodeAttributeDeclaration $value The  object to insert.
     * @return void
     */
    public function Insert($index, $value) {}

    /**
     * Removes the specified  object from the collection.
     * @param \System\CodeDom\CodeAttributeDeclaration $value The  object to remove from the collection.
     * @return void
     */
    public function Remove($value) {}

}
