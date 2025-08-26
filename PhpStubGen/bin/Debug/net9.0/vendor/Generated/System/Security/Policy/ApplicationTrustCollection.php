<?php
declare(strict_types=1);

namespace System\Security\Policy;

/**
 * Stub generated from .NET type System.Security.Policy.ApplicationTrustCollection
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a collection of  objects. This class cannot be inherited.
 */
class ApplicationTrustCollection implements \System\Collections\ICollection
{
    /**
     * @var int
     * Gets the number of items contained in the collection.
     */
    public $Count;

    /**
     * @var bool
     * Gets a value indicating whether access to the collection is synchronized (thread safe).
     */
    public $IsSynchronized;

    /**
     * @var \System\Object
     * Gets an object that can be used to synchronize access to the collection.
     */
    public $SyncRoot;

    /**
     * @method void AddRange(\System\Security\Policy\ApplicationTrustCollection $trusts)
     * @method void Remove(\System\ApplicationIdentity $applicationIdentity, \System\Security\Policy\ApplicationVersionMatch $versionMatch)
     * @method void RemoveRange(\System\Security\Policy\ApplicationTrustCollection $trusts)
     */
    /**
     * Adds an element to the collection.
     * @param \System\Security\Policy\ApplicationTrust $trust The  object to add.
     * @return int The index at which the new element was inserted.
     */
    public function Add($trust) {}

    /**
     * Copies the elements of the specified  array to the end of the collection.
     * @param array $trusts An array of type  containing the objects to add to the collection.
     * @return void
     */
    public function AddRange($trusts) {}

    /**
     * Removes all the application trusts from the collection.
     * @return void
     */
    public function Clear() {}

    /**
     * Copies the entire collection to a compatible one-dimensional array, starting at the specified index of the target array.
     * @param array $array The one-dimensional array of type  that is the destination of the elements copied from the current collection.
     * @param int $index The zero-based index in  at which copying begins.
     * @return void
     */
    public function CopyTo($array, $index) {}

    /**
     * Gets the application trusts in the collection that match the specified application identity.
     * @param \System\ApplicationIdentity $applicationIdentity An  object describing the application to find.
     * @param \System\Security\Policy\ApplicationVersionMatch $versionMatch One of the  values.
     * @return \System\Security\Policy\ApplicationTrustCollection An  containing all matching  objects.
     */
    public function Find($applicationIdentity, $versionMatch) {}

    /**
     * Returns an object that can be used to iterate over the collection.
     * @return \System\Security\Policy\ApplicationTrustEnumerator An  that can be used to iterate over the collection.
     */
    public function GetEnumerator() {}

    /**
     * Removes the specified application trust from the collection.
     * @param \System\Security\Policy\ApplicationTrust $trust The  object to remove.
     * @return void
     */
    public function Remove($trust) {}

    /**
     * Removes the application trust objects in the specified array from the collection.
     * @param array $trusts A one-dimensional array of type  that contains items to be removed from the current collection.
     * @return void
     */
    public function RemoveRange($trusts) {}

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
