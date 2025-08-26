<?php
declare(strict_types=1);

namespace System\CodeDom;

/**
 * Stub generated from .NET type System.CodeDom.CodeNamespaceImportCollection
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a collection of  objects.
 */
class CodeNamespaceImportCollection implements \System\Collections\IList
{
    /**
     * @var int
     * Gets the number of namespaces in the collection.
     */
    public $Count;

    /**
     * Adds a  object to the collection.
     * @param \System\CodeDom\CodeNamespaceImport $value The  object to add to the collection.
     * @return void
     */
    public function Add($value) {}

    /**
     * Adds a set of  objects to the collection.
     * @param array $value An array of type  that contains the objects to add to the collection.
     * @return void
     */
    public function AddRange($value) {}

    /**
     * Clears the collection of members.
     * @return void
     */
    public function Clear() {}

    /**
     * Gets an enumerator that enumerates the collection members.
     * @return \System\Collections\IEnumerator An  that indicates the collection members.
     */
    public function GetEnumerator() {}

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
     * @return bool
     */
    public function Contains($value) {}

    /**
     * @return bool
     */
    public function get_IsReadOnly() {}

    /**
     * @return bool
     */
    public function get_IsFixedSize() {}

    /**
     * @param \System\Object $value
     * @return int
     */
    public function IndexOf($value) {}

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

}
