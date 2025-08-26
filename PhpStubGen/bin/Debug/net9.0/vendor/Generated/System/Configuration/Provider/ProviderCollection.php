<?php
declare(strict_types=1);

namespace System\Configuration\Provider;

/**
 * Stub generated from .NET type System.Configuration.Provider.ProviderCollection
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a collection of provider objects that inherit from .
 */
class ProviderCollection implements \System\Collections\ICollection
{
    /**
     * @var int
     * Gets the number of providers in the collection.
     */
    public $Count;

    /**
     * @var bool
     * Gets a value indicating whether access to the collection is synchronized (thread safe).
     */
    public $IsSynchronized;

    /**
     * @var \System\Object
     * Gets the current object.
     */
    public $SyncRoot;

    /**
     * Returns an object that implements the  interface to iterate through the collection.
     * @return \System\Collections\IEnumerator An object that implements  to iterate through the collection.
     */
    public function GetEnumerator() {}

    /**
     * Adds a provider to the collection.
     * @param \System\Configuration\Provider\ProviderBase $provider The provider to be added.
     * @return void
     */
    public function Add($provider) {}

    /**
     * Removes a provider from the collection.
     * @param string $name The name of the provider to be removed.
     * @return void
     */
    public function Remove($name) {}

    /**
     * Sets the collection to be read-only.
     * @return void
     */
    public function SetReadOnly() {}

    /**
     * Removes all items from the collection.
     * @return void
     */
    public function Clear() {}

    /**
     * Copies the contents of the collection to the given array starting at the specified index.
     * @param array $array The array to copy the elements of the collection to.
     * @param int $index The index of the collection item at which to start the copying process.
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
