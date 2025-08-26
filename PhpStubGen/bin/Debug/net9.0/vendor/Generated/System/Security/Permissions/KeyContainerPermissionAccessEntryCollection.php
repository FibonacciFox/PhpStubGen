<?php
declare(strict_types=1);

namespace System\Security\Permissions;

/**
 * Stub generated from .NET type System.Security.Permissions.KeyContainerPermissionAccessEntryCollection
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a collection of  objects. This class cannot be inherited.
 */
class KeyContainerPermissionAccessEntryCollection implements \System\Collections\ICollection
{
    /**
     * @var int
     * Gets the number of items in the collection.
     */
    public $Count;

    /**
     * @var bool
     * Gets a value indicating whether the collection is synchronized (thread safe).
     */
    public $IsSynchronized;

    /**
     * @var \System\Object
     * Gets an object that can be used to synchronize access to the collection.
     */
    public $SyncRoot;

    /**
     * @method void CopyTo(\System\Array $array, int $index)
     */
    /**
     * Adds a  object to the collection.
     * @param \System\Security\Permissions\KeyContainerPermissionAccessEntry $accessEntry The  object to add.
     * @return int The index at which the new element was inserted.
     */
    public function Add($accessEntry) {}

    /**
     * Removes all the  objects from the collection.
     * @return void
     */
    public function Clear() {}

    /**
     * Gets the index in the collection of the specified  object, if it exists in the collection.
     * @param \System\Security\Permissions\KeyContainerPermissionAccessEntry $accessEntry The  object to locate.
     * @return int The index of the specified  object in the collection, or -1 if no match is found.
     */
    public function IndexOf($accessEntry) {}

    /**
     * Removes the specified  object from the collection.
     * @param \System\Security\Permissions\KeyContainerPermissionAccessEntry $accessEntry The  object to remove.
     * @return void
     */
    public function Remove($accessEntry) {}

    /**
     * Returns a  object that can be used to iterate through the objects in the collection.
     * @return \System\Security\Permissions\KeyContainerPermissionAccessEntryEnumerator A  object that can be used to iterate through the collection.
     */
    public function GetEnumerator() {}

    /**
     * Copies the elements of the collection to a compatible one-dimensional array, starting at the specified index of the target array.
     * @param array $array The one-dimensional  array that is the destination of the elements copied from the current collection.
     * @param int $index The index in  at which copying begins.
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
