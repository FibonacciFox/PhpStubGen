<?php
declare(strict_types=1);

namespace System\Security\Cryptography\Xml;

/**
 * Stub generated from .NET type System.Security.Cryptography.Xml.ReferenceList
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents the  element used in XML encryption. This class cannot be inherited.
 */
class ReferenceList implements \System\Collections\IList
{
    /**
     * @var int
     * Gets the number of elements contained in the  object.
     */
    public $Count;

    /**
     * @var \System\Object
     * Gets an object that can be used to synchronize access to the  object.
     */
    public $SyncRoot;

    /**
     * @var bool
     * Gets a value that indicates whether access to the  object is synchronized (thread safe).
     */
    public $IsSynchronized;

    /**
     * Returns an enumerator that iterates through a  collection.
     * @return \System\Collections\IEnumerator An  object that can be used to iterate through a  collection.
     */
    public function GetEnumerator() {}

    /**
     * Adds a  or  object to the  collection.
     * @param \System\Object $value A  or  object to add to the  collection.
     * @return int The position at which the new element was inserted.
     */
    public function Add($value) {}

    /**
     * Removes all items from the  collection.
     * @return void
     */
    public function Clear() {}

    /**
     * Determines whether the  collection contains a specific  or  object.
     * @param \System\Object $value The  or  object to locate in the  collection.
     * @return bool if the  or  object is found in the  collection; otherwise, .
     */
    public function Contains($value) {}

    /**
     * Determines the index of a specific item in the  collection.
     * @param \System\Object $value The  or  object to locate in the  collection.
     * @return int The index of  if found in the collection; otherwise, -1.
     */
    public function IndexOf($value) {}

    /**
     * Inserts a  or  object into the  collection at the specified position.
     * @param int $index The zero-based index at which  should be inserted.
     * @param \System\Object $value A  or  object to insert into the  collection.
     * @return void
     */
    public function Insert($index, $value) {}

    /**
     * Removes the first occurrence of a specific  or  object from the  collection.
     * @param \System\Object $value The  or  object to remove from the  collection.
     * @return void
     */
    public function Remove($value) {}

    /**
     * Removes the  or  object at the specified index.
     * @param int $index The zero-based index of the  or  object to remove.
     * @return void
     */
    public function RemoveAt($index) {}

    /**
     * Returns the  or  object at the specified index.
     * @param int $index The index of the  or  object to return.
     * @return \System\Security\Cryptography\Xml\EncryptedReference The  or  object at the specified index.
     */
    public function Item($index) {}

    /**
     * Copies the elements of the  object to an array, starting at a specified array index.
     * @param \System\Array $array The one-dimensional  object that is the destination of the elements copied from the  object. The array must have zero-based indexing.
     * @param int $index The zero-based index in  at which copying begins.
     * @return void
     */
    public function CopyTo($array, $index) {}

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
     * @return bool
     */
    public function get_IsReadOnly() {}

    /**
     * @return bool
     */
    public function get_IsFixedSize() {}

}
