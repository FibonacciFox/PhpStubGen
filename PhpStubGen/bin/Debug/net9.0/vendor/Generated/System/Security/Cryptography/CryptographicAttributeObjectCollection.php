<?php
declare(strict_types=1);

namespace System\Security\Cryptography;

/**
 * Stub generated from .NET type System.Security.Cryptography.CryptographicAttributeObjectCollection
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Contains a set of  objects.
 */
class CryptographicAttributeObjectCollection implements \System\Collections\ICollection
{
    /**
     * @var int
     * Gets the number of items in the collection.
     */
    public $Count;

    /**
     * @var bool
     * Gets a value that indicates whether access to the collection is synchronized, or thread safe.
     */
    public $IsSynchronized;

    /**
     * @var \System\Object
     * Gets an  object used to synchronize access to the collection.
     */
    public $SyncRoot;

    /**
     * @method int Add(\System\Security\Cryptography\CryptographicAttributeObject $attribute)
     */
    /**
     * Adds the specified  object to the collection.
     * @param \System\Security\Cryptography\AsnEncodedData $asnEncodedData The  object to add to the collection.
     * @return int if the method returns the zero-based index of the added item; otherwise, .
     */
    public function Add($asnEncodedData) {}

    /**
     * Removes the specified  object from the collection.
     * @param \System\Security\Cryptography\CryptographicAttributeObject $attribute The  object to remove from the collection.
     * @return void
     */
    public function Remove($attribute) {}

    /**
     * Gets a  object for the collection.
     * @return \System\Security\Cryptography\CryptographicAttributeObjectEnumerator if the method returns a  object that can be used to enumerate the collection; otherwise, .
     */
    public function GetEnumerator() {}

    /**
     * Copies the  collection to an array of  objects.
     * @param array $array An array of  objects that the collection is copied to.
     * @param int $index The zero-based index in  to which the collection is to be copied.
     * @return void
     */
    public function CopyTo($array, $index) {}

    /**
     * @return int
     */
    public function get_Count() {}

    /**
     * @return \System\Object
     */
    public function get_SyncRoot() {}

    /**
     * @return bool
     */
    public function get_IsSynchronized() {}

}
