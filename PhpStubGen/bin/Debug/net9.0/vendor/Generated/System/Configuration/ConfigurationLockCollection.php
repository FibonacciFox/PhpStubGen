<?php
declare(strict_types=1);

namespace System\Configuration;

/**
 * Stub generated from .NET type System.Configuration.ConfigurationLockCollection
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Contains a collection of locked configuration objects. This class cannot be inherited.
 */
class ConfigurationLockCollection implements \System\Collections\ICollection
{
    /**
     * @var bool
     * Gets a value specifying whether the collection has been modified.
     */
    public $IsModified;

    /**
     * @var string
     * Gets a list of configuration objects contained in the collection.
     */
    public $AttributeList;

    /**
     * @var bool
     * Gets a value specifying whether the collection of locked objects has parent elements.
     */
    public $HasParentElements;

    /**
     * @var int
     * Gets the number of locked configuration objects contained in the collection.
     */
    public $Count;

    /**
     * @var bool
     * Gets a value specifying whether the collection is synchronized.
     */
    public $IsSynchronized;

    /**
     * @var \System\Object
     * Gets an object used to synchronize access to this  collection.
     */
    public $SyncRoot;

    /**
     * Gets an  object, which is used to iterate through this  collection.
     * @return \System\Collections\IEnumerator An  object.
     */
    public function GetEnumerator() {}

    /**
     * Locks a configuration object by adding it to the collection.
     * @param string $name The name of the configuration object.
     * @return void
     */
    public function Add($name) {}

    /**
     * Removes a configuration object from the collection.
     * @param string $name The name of the configuration object.
     * @return void
     */
    public function Remove($name) {}

    /**
     * Clears all configuration objects from the collection.
     * @return void
     */
    public function Clear() {}

    /**
     * Verifies whether a specific configuration object is locked.
     * @param string $name The name of the configuration object to verify.
     * @return bool if the  contains the specified configuration object; otherwise, .
     */
    public function Contains($name) {}

    /**
     * Copies the entire  collection to a compatible one-dimensional , starting at the specified index of the target array.
     * @param array $array A one-dimensional  that is the destination of the elements copied from the . The  must have zero-based indexing.
     * @param int $index The zero-based index in  at which copying begins.
     * @return void
     */
    public function CopyTo($array, $index) {}

    /**
     * Verifies whether a specific configuration object is read-only.
     * @param string $name The name of the configuration object to verify.
     * @return bool if the specified configuration object in the  collection is read-only; otherwise, .
     */
    public function IsReadOnly($name) {}

    /**
     * Locks a set of configuration objects based on the supplied list.
     * @param string $attributeList A comma-delimited string.
     * @return void
     */
    public function SetFromList($attributeList) {}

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
