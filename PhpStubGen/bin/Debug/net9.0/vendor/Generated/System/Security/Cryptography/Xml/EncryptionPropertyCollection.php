<?php
declare(strict_types=1);

namespace System\Security\Cryptography\Xml;

/**
 * Stub generated from .NET type System.Security.Cryptography.Xml.EncryptionPropertyCollection
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a collection of  classes used in XML encryption. This class cannot be inherited.
 */
class EncryptionPropertyCollection implements \System\Collections\IList
{
    /**
     * @var int
     * Gets the number of elements contained in the  object.
     */
    public $Count;

    /**
     * @var bool
     * Gets a value that indicates whether the  object has a fixed size.
     */
    public $IsFixedSize;

    /**
     * @var bool
     * Gets a value that indicates whether the  object is read-only.
     */
    public $IsReadOnly;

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
     * @method void CopyTo(array $array, int $index)
     */
    /**
     * Returns an enumerator that iterates through an  object.
     * @return \System\Collections\IEnumerator An  object that can be used to iterate through an  object.
     */
    public function GetEnumerator() {}

    /**
     * Adds an  object to the  object.
     * @param \System\Security\Cryptography\Xml\EncryptionProperty $value An  object to add to the  object.
     * @return int The position at which the new element is inserted.
     */
    public function Add($value) {}

    /**
     * Removes all items from the  object.
     * @return void
     */
    public function Clear() {}

    /**
     * Determines whether the  object contains a specific  object.
     * @param \System\Security\Cryptography\Xml\EncryptionProperty $value The  object to locate in the  object.
     * @return bool if the  object is found in the  object; otherwise, .
     */
    public function Contains($value) {}

    /**
     * Determines the index of a specific item in the  object.
     * @param \System\Security\Cryptography\Xml\EncryptionProperty $value The  object to locate in the  object.
     * @return int The index of  if found in the collection; otherwise, -1.
     */
    public function IndexOf($value) {}

    /**
     * Inserts an  object into the  object at the specified position.
     * @param int $index The zero-based index at which  should be inserted.
     * @param \System\Security\Cryptography\Xml\EncryptionProperty $value An  object to insert into the  object.
     * @return void
     */
    public function Insert($index, $value) {}

    /**
     * Removes the first occurrence of a specific  object from the  object.
     * @param \System\Security\Cryptography\Xml\EncryptionProperty $value The  object to remove from the  object.
     * @return void
     */
    public function Remove($value) {}

    /**
     * Removes the  object at the specified index.
     * @param int $index The zero-based index of the  object to remove.
     * @return void
     */
    public function RemoveAt($index) {}

    /**
     * Returns the  object at the specified index.
     * @param int $index The index of the  object to return.
     * @return \System\Security\Cryptography\Xml\EncryptionProperty The  object at the specified index.
     */
    public function Item($index) {}

    /**
     * Copies the elements of the  object to an array, starting at a particular array index.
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
