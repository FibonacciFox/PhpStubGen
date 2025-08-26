<?php
declare(strict_types=1);

namespace System\Configuration;

/**
 * Stub generated from .NET type System.Configuration.ConfigurationElementCollection
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a configuration element containing a collection of child elements.
 */
abstract class ConfigurationElementCollection extends \System\Configuration\ConfigurationElement implements \System\Collections\ICollection
{
    /**
     * @var bool
     * Gets or sets a value that specifies whether the collection has been cleared.
     */
    public $EmitClear;

    /**
     * @var \System\Configuration\ConfigurationElementCollectionType
     * Gets the type of the .
     */
    public $CollectionType;

    /**
     * @var int
     * Gets the number of elements in the collection.
     */
    public $Count;

    /**
     * @var bool
     * Gets a value indicating whether access to the collection is synchronized.
     */
    public $IsSynchronized;

    /**
     * @var \System\Object
     * Gets an object used to synchronize access to the .
     */
    public $SyncRoot;

    /**
     * Gets an  which is used to iterate through the .
     * @return \System\Collections\IEnumerator An  which is used to iterate through the .
     */
    public function GetEnumerator() {}

    /**
     * Indicates whether the  object is read only.
     * @return bool if the  object is read only; otherwise, .
     */
    public function IsReadOnly() {}

    /**
     * Compares the  to the specified object.
     * @param \System\Object $compareTo The object to compare.
     * @return bool if the object to compare with is equal to the current  instance; otherwise, . The default is .
     */
    public function Equals($compareTo) {}

    /**
     * Gets a unique value representing the  instance.
     * @return int A unique value representing the  current instance.
     */
    public function GetHashCode() {}

    /**
     * Copies the contents of the  to an array.
     * @param array $array Array to which to copy the contents of the .
     * @param int $index Index location at which to begin copying.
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
