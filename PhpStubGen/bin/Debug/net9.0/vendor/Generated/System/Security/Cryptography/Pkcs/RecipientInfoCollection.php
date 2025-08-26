<?php
declare(strict_types=1);

namespace System\Security\Cryptography\Pkcs;

/**
 * Stub generated from .NET type System.Security.Cryptography.Pkcs.RecipientInfoCollection
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The  class represents a collection of  objects.  implements the  interface.
 */
class RecipientInfoCollection implements \System\Collections\ICollection
{
    /**
     * @var int
     * The  property retrieves the number of items in the  collection.
     */
    public $Count;

    /**
     * @var bool
     * The  property retrieves whether access to the collection is synchronized, or thread safe. This property always returns , which means the collection is not thread safe.
     */
    public $IsSynchronized;

    /**
     * @var \System\Object
     * The  property retrieves an  object used to synchronize access to the  collection.
     */
    public $SyncRoot;

    /**
     * @method void CopyTo(array $array, int $index)
     */
    /**
     * The  method returns a  object for the  collection.
     * @return \System\Security\Cryptography\Pkcs\RecipientInfoEnumerator A  object that can be used to enumerate the  collection.
     */
    public function GetEnumerator() {}

    /**
     * The  method copies the  collection to an array.
     * @param \System\Array $array An  object to which  the  collection is to be copied.
     * @param int $index The zero-based index in  where the  collection is copied.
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
