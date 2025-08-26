<?php
declare(strict_types=1);

namespace System\Configuration;

/**
 * Stub generated from .NET type System.Configuration.ConfigurationPropertyCollection
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a collection of configuration-element properties.
 */
class ConfigurationPropertyCollection implements \System\Collections\ICollection
{
    /**
     * @var int
     * Gets the number of properties in the collection.
     */
    public $Count;

    /**
     * @var bool
     * Gets a value indicating whether access to the collection is synchronized (thread safe).
     */
    public $IsSynchronized;

    /**
     * @var \System\Object
     * Gets the object to synchronize access to the collection.
     */
    public $SyncRoot;

    /**
     * Gets the  object as it applies to the collection.
     * @return \System\Collections\IEnumerator The  object as it applies to the collection.
     */
    public function GetEnumerator() {}

    /**
     * Copies this ConfigurationPropertyCollection to an array.
     * @param array $array Array to which to copy.
     * @param int $index Index at which to begin copying.
     * @return void
     */
    public function CopyTo($array, $index) {}

    /**
     * Specifies whether the configuration property is contained in this collection.
     * @param string $name An identifier for the  to verify.
     * @return bool if the specified  is contained in the collection; otherwise, .
     */
    public function Contains($name) {}

    /**
     * Adds a configuration property to the collection.
     * @param \System\Configuration\ConfigurationProperty $property The  to add.
     * @return void
     */
    public function Add($property) {}

    /**
     * Removes a configuration property from the collection.
     * @param string $name The  to remove.
     * @return bool if the specified  was removed; otherwise, .
     */
    public function Remove($name) {}

    /**
     * Removes all configuration property objects from the collection.
     * @return void
     */
    public function Clear() {}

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
