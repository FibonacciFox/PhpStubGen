<?php
declare(strict_types=1);

namespace Pchp\Library\Spl;

/**
 * Stub generated from .NET type Pchp.Library.Spl.SplDoublyLinkedList
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The SplDoublyLinkedList class provides the main functionalities of a doubly linked list.
 */
class SplDoublyLinkedList implements \Iterator, \ArrayAccess, \Pchp\Library\Spl\Countable
{
    /**
     * @return void
     */
    public function __construct() {}

    /**
     * @param \Pchp\Core\PhpValue $index
     * @param \Pchp\Core\PhpValue $newval
     * @return void
     */
    public function add($index, $newval) {}

    /**
     * @return \Pchp\Core\PhpValue
     */
    public function bottom() {}

    /**
     * @return int
     */
    public function getIteratorMode() {}

    /**
     * @return bool
     */
    public function isEmpty() {}

    /**
     * @return \Pchp\Core\PhpValue
     */
    public function pop() {}

    /**
     * @return void
     */
    public function prev() {}

    /**
     * @param \Pchp\Core\PhpValue $value
     * @return void
     */
    public function push($value) {}

    /**
     * @param int $mode
     * @return void
     */
    public function setIteratorMode($mode) {}

    /**
     * @return \Pchp\Core\PhpValue
     */
    public function shift() {}

    /**
     * @return \Pchp\Core\PhpValue
     */
    public function top() {}

    /**
     * @param \Pchp\Core\PhpValue $value
     * @return void
     */
    public function unshift($value) {}

    /**
     * @return int
     */
    public function count() {}

    /**
     * @param \Pchp\Core\PhpValue $offset
     * @return \Pchp\Core\PhpValue
     */
    public function offsetGet($offset) {}

    /**
     * @param \Pchp\Core\PhpValue $offset
     * @param \Pchp\Core\PhpValue $value
     * @return void
     */
    public function offsetSet($offset, $value) {}

    /**
     * @param \Pchp\Core\PhpValue $offset
     * @return void
     */
    public function offsetUnset($offset) {}

    /**
     * @param \Pchp\Core\PhpValue $offset
     * @return bool
     */
    public function offsetExists($offset) {}

    /**
     * @return void
     */
    public function rewind() {}

    /**
     * @return void
     */
    public function next() {}

    /**
     * @return bool
     */
    public function valid() {}

    /**
     * @return \Pchp\Core\PhpValue
     */
    public function key() {}

    /**
     * @return \Pchp\Core\PhpValue
     */
    public function current() {}

    /**
     * Gets a serialized string representation of the List.
     * @return \Pchp\Core\PhpString
     */
    public function serialize() {}

    /**
     * Constructs the SplDoublyLinkedList out of a serialized string representation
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
