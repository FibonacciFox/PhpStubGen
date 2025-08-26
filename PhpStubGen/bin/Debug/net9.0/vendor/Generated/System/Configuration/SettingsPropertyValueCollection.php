<?php
declare(strict_types=1);

namespace System\Configuration;

/**
 * Stub generated from .NET type System.Configuration.SettingsPropertyValueCollection
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Contains a collection of settings property values that map  objects to  objects.
 */
class SettingsPropertyValueCollection implements \System\ICloneable, \System\Collections\ICollection
{
    /**
     * @var int
     * Gets a value that specifies the number of  objects in the collection.
     */
    public $Count;

    /**
     * @var bool
     * Gets a value that indicates whether access to the collection is synchronized (thread safe).
     */
    public $IsSynchronized;

    /**
     * @var \System\Object
     * Gets the object to synchronize access to the collection.
     */
    public $SyncRoot;

    /**
     * Adds a  object to the collection.
     * @param \System\Configuration\SettingsPropertyValue $property A  object.
     * @return void
     */
    public function Add($property) {}

    /**
     * Removes a  object from the collection.
     * @param string $name The name of the  object.
     * @return void
     */
    public function Remove($name) {}

    /**
     * Gets the  object as it applies to the collection.
     * @return \System\Collections\IEnumerator The  object as it applies to the collection.
     */
    public function GetEnumerator() {}

    /**
     * Creates a copy of the existing collection.
     * @return \System\Object A  class.
     */
    public function Clone() {}

    /**
     * Sets the collection to be read-only.
     * @return void
     */
    public function SetReadOnly() {}

    /**
     * Removes all  objects from the collection.
     * @return void
     */
    public function Clear() {}

    /**
     * Copies this  collection to an array.
     * @param \System\Array $array The array to copy the collection to.
     * @param int $index The index at which to begin copying.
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
