<?php
declare(strict_types=1);

namespace Pchp\Library\Spl;

/**
 * Stub generated from .NET type Pchp.Library.Spl.SplObjectStorage
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The class provides a map from objects to data or, by ignoring data, an object set. This dual purpose can be useful in many cases involving the need to uniquely identify objects.
 */
class SplObjectStorage implements \Pchp\Library\Spl\Countable, \Iterator, \Serializable, \ArrayAccess
{
    /**
     * Adds all objects-data pairs from a different storage in the current storage.
     * @param \Pchp\Library\Spl\SplObjectStorage $storage
     * @return void
     */
    public function addAll($storage) {}

    /**
     * Adds an object inside the storage, and optionally associate it to some data.
     * @param \System\Object $object
     * @param \Pchp\Core\PhpValue $data
     * @return void
     */
    public function attach($object, $data = null) {}

    /**
     * Checks if the storage contains the object provided.
     * @param \System\Object $object
     * @return bool
     */
    public function contains($object) {}

    /**
     * Removes the object from the storage.
     * @param \System\Object $object
     * @return void
     */
    public function detach($object) {}

    /**
     * This method calculates an identifier for the objects added to an SplObjectStorage object.
     * @param \System\Object $object
     * @return string
     */
    public function getHash($object) {}

    /**
     * Returns the data, or info, associated with the object pointed by the current iterator position.
     * @return \Pchp\Core\PhpValue
     */
    public function getInfo() {}

    /**
     * Associates data, or info, with the object currently pointed to by the iterator.
     * @param \Pchp\Core\PhpValue $data
     * @return void
     */
    public function setInfo($data) {}

    /**
     * Removes objects contained in another storage from the current storage.
     * @param \Pchp\Library\Spl\SplObjectStorage $storage
     * @return void
     */
    public function removeAll($storage) {}

    /**
     * Removes all objects except for those contained in another storage from the current storage.
     * @param \Pchp\Library\Spl\SplObjectStorage $storage
     * @return void
     */
    public function removeAllExcept($storage) {}

    /**
     * Counts the number of objects in the storage.
     * @return int
     */
    public function count() {}

    /**
     * Returns the current storage entry.
     * @return \Pchp\Core\PhpValue
     */
    public function current() {}

    /**
     * @return \Pchp\Core\PhpValue
     */
    public function key() {}

    /**
     * Moves the iterator to the next object in the storage.
     * @return void
     */
    public function next() {}

    /**
     * Rewind the iterator to the first storage element.
     * @return void
     */
    public function rewind() {}

    /**
     * Returns if the current iterator entry is valid.
     * @return bool
     */
    public function valid() {}

    /**
     * Checks whether an object exists in the storage.
     * @param \Pchp\Core\PhpValue $offset
     * @return bool
     */
    public function offsetExists($offset) {}

    /**
     * Returns the data associated with an object in the storage.
     * @param \Pchp\Core\PhpValue $offset
     * @return \Pchp\Core\PhpValue
     */
    public function offsetGet($offset) {}

    /**
     * Associate data to an object in the storage.
     * @param \Pchp\Core\PhpValue $offset
     * @param \Pchp\Core\PhpValue $value
     * @return void
     */
    public function offsetSet($offset, $value = null) {}

    /**
     * Removes an object from the storage.
     * @param \Pchp\Core\PhpValue $offset
     * @return void
     */
    public function offsetUnset($offset) {}

    /**
     * Returns a string representation of the storage.
     * @return \Pchp\Core\PhpString
     */
    public function serialize() {}

    /**
     * Unserializes storage entries and attach them to the current storage.
     * @param \Pchp\Core\PhpString $serialized
     * @return void
     */
    public function unserialize($serialized) {}

    /**
     * @return \Pchp\Core\PhpArray
     */
    public function __serialize() {}

    /**
     * @param \Pchp\Core\PhpArray $array
     * @return void
     */
    public function __unserialize($array) {}

}
