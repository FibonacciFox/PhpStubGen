<?php
declare(strict_types=1);

namespace System\CodeDom\Compiler;

/**
 * Stub generated from .NET type System.CodeDom.Compiler.CompilerErrorCollection
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a collection of  objects.
 */
class CompilerErrorCollection extends \System\Collections\CollectionBase
{
    /**
     * @var bool
     * Gets a value that indicates whether the collection contains errors.
     */
    public $HasErrors;

    /**
     * @var bool
     * Gets a value that indicates whether the collection contains warnings.
     */
    public $HasWarnings;

    /**
     * @method void AddRange(\System\CodeDom\Compiler\CompilerErrorCollection $value)
     */
    /**
     * Adds the specified  object to the error collection.
     * @param \System\CodeDom\Compiler\CompilerError $value The  object to add.
     * @return int The index at which the new element was inserted.
     */
    public function Add($value) {}

    /**
     * Copies the elements of an array to the end of the error collection.
     * @param array $value An array of type  that contains the objects to add to the collection.
     * @return void
     */
    public function AddRange($value) {}

    /**
     * Gets a value that indicates whether the collection contains the specified  object.
     * @param \System\CodeDom\Compiler\CompilerError $value The  to locate.
     * @return bool if the  is contained in the collection; otherwise, .
     */
    public function Contains($value) {}

    /**
     * Copies the collection values to a one-dimensional  instance at the specified index.
     * @param array $array The one-dimensional  that is the destination of the values copied from .
     * @param int $index The index in the array at which to start copying.
     * @return void
     */
    public function CopyTo($array, $index) {}

    /**
     * Gets the index of the specified  object in the collection, if it exists in the collection.
     * @param \System\CodeDom\Compiler\CompilerError $value The  to locate.
     * @return int The index of the specified  in the , if found; otherwise, -1.
     */
    public function IndexOf($value) {}

    /**
     * Inserts the specified  into the collection at the specified index.
     * @param int $index The zero-based index where the compiler error should be inserted.
     * @param \System\CodeDom\Compiler\CompilerError $value The  to insert.
     * @return void
     */
    public function Insert($index, $value) {}

    /**
     * Removes a specific  from the collection.
     * @param \System\CodeDom\Compiler\CompilerError $value The  to remove from the .
     * @return void
     */
    public function Remove($value) {}

}
