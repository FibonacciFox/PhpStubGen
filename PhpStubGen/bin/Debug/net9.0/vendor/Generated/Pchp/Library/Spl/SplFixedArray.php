<?php
declare(strict_types=1);

namespace Pchp\Library\Spl;

/**
 * Stub generated from .NET type Pchp.Library.Spl.SplFixedArray
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class SplFixedArray implements \ArrayAccess, \Iterator, \Pchp\Library\Spl\Countable
{
    /**
     * Constructs an  object.
     * @param int $size The initial array size.
     * @return void
     */
    public function __construct($size = null) {}

    /**
     * Import the PHP array array in a new SplFixedArray instance.
     * @param \Pchp\Core\PhpArray $array Source array.
     * @param bool $save_indexes Whether to preserve integer indexes.
     * @return \Pchp\Library\Spl\SplFixedArray New instance of  with copies of elements from .
     */
    public static function fromArray($array, $save_indexes = null) {}

    /**
     * @return \Pchp\Core\PhpArray
     */
    public function toArray() {}

    /**
     * @return int
     */
    public function getSize() {}

    /**
     * @param int $size
     * @return void
     */
    public function setSize($size) {}

    /**
     * @return void
     */
    public function __wakeup() {}

    /**
     * Rewinds the iterator to the first element.
     * @return void
     */
    public function rewind() {}

    /**
     * Moves forward to next element.
     * @return void
     */
    public function next() {}

    /**
     * Checks if there is a current element after calls to  or .
     * @return bool bool.
     */
    public function valid() {}

    /**
     * Returns the key of the current element.
     * @return \Pchp\Core\PhpValue
     */
    public function key() {}

    /**
     * Returns the current element (value).
     * @return \Pchp\Core\PhpValue
     */
    public function current() {}

    /**
     * Returns the value at specified offset.
     * @param \Pchp\Core\PhpValue $offset
     * @return \Pchp\Core\PhpValue
     */
    public function offsetGet($offset) {}

    /**
     * Assigns a value to the specified offset.
     * @param \Pchp\Core\PhpValue $offset
     * @param \Pchp\Core\PhpValue $value
     * @return void
     */
    public function offsetSet($offset, $value) {}

    /**
     * Unsets an offset.
     * @param \Pchp\Core\PhpValue $offset
     * @return void
     */
    public function offsetUnset($offset) {}

    /**
     * Whether an offset exists.
     * @param \Pchp\Core\PhpValue $offset
     * @return bool
     */
    public function offsetExists($offset) {}

    /**
     * Count elements of an object.
     * @return int The custom count as an integer.
     */
    public function count() {}

}
