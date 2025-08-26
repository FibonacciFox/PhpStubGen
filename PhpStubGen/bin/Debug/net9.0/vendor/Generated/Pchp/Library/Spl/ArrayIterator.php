<?php
declare(strict_types=1);

namespace Pchp\Library\Spl;

/**
 * Stub generated from .NET type Pchp.Library.Spl.ArrayIterator
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * This iterator allows to unset and modify values and keys while iterating over Arrays and Objects.  When you want to iterate over the same array multiple times you need to instantiate ArrayObject and let it create ArrayIterator instances that refer to it either by using foreach or by calling its getIterator() method manually.
 */
class ArrayIterator implements \ArrayAccess, \Pchp\Library\Spl\SeekableIterator, \Pchp\Library\Spl\Countable, \Serializable
{
    /**
     * @param \Pchp\Core\PhpValue $prop
     * @param \Pchp\Core\PhpValue $value
     * @return void
     */
    public function __set($prop, $value) {}

    /**
     * @param \Pchp\Core\PhpValue $prop
     * @return \Pchp\Core\PhpValue
     */
    public function __get($prop) {}

    /**
     * Constructs the array iterator.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param \Pchp\Core\PhpValue $array The array or object to be iterated on.
     * @param int $flags Flags to control the behaviour of the ArrayIterator object. See ArrayIterator::setFlags().
     * @return void
     */
    public function __construct($ctx, $array = null, $flags = null) {}

    /**
     * @param \Pchp\Core\IPhpCallable $cmp_function
     * @return void
     */
    public function uasort($cmp_function) {}

    /**
     * @param \Pchp\Core\IPhpCallable $cmp_function
     * @return void
     */
    public function uksort($cmp_function) {}

    /**
     * @return void
     */
    public function natsort() {}

    /**
     * @return void
     */
    public function natcasesort() {}

    /**
     * @return void
     */
    public function ksort() {}

    /**
     * @return void
     */
    public function asort() {}

    /**
     * @return int
     */
    public function getFlags() {}

    /**
     * @param int $flags
     * @return void
     */
    public function setFlags($flags) {}

    /**
     * @return \Pchp\Core\PhpArray
     */
    public function getArrayCopy() {}

    /**
     * @param \Pchp\Core\PhpValue $value
     * @return void
     */
    public function append($value) {}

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
     * @param \Pchp\Core\PhpValue $index
     * @return \Pchp\Core\PhpValue
     */
    public function offsetGet($index) {}

    /**
     * @param \Pchp\Core\PhpValue $index
     * @param \Pchp\Core\PhpValue $value
     * @return void
     */
    public function offsetSet($index, $value) {}

    /**
     * @param \Pchp\Core\PhpValue $index
     * @return void
     */
    public function offsetUnset($index) {}

    /**
     * @param \Pchp\Core\PhpValue $index
     * @return bool
     */
    public function offsetExists($index) {}

    /**
     * @param int $position
     * @return void
     */
    public function seek($position) {}

    /**
     * @return int
     */
    public function count() {}

    /**
     * @return \Pchp\Core\PhpString
     */
    public function serialize() {}

    /**
     * @param \Pchp\Core\PhpString $data
     * @return void
     */
    public function unserialize($data) {}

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
