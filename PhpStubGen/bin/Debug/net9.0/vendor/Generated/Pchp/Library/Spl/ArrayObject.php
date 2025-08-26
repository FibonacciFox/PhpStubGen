<?php
declare(strict_types=1);

namespace Pchp\Library\Spl;

/**
 * Stub generated from .NET type Pchp.Library.Spl.ArrayObject
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * This class allows objects to work as arrays.
 */
class ArrayObject implements \IteratorAggregate, \ArrayAccess, \Serializable, \Pchp\Library\Spl\Countable, \Pchp\Core\IPhpEnumerable
{
    /**
     * @param \Pchp\Core\PhpValue $index
     * @return bool
     */
    public function offsetExists($index) {}

    /**
     * @param \Pchp\Core\PhpValue $index
     * @return \Pchp\Core\PhpValue
     */
    public function offsetGet($index) {}

    /**
     * @param \Pchp\Core\PhpValue $index
     * @param \Pchp\Core\PhpValue $newval
     * @return void
     */
    public function offsetSet($index, $newval) {}

    /**
     * @param \Pchp\Core\PhpValue $index
     * @return void
     */
    public function offsetUnset($index) {}

    /**
     * @return int
     */
    public function count() {}

    /**
     * @return \Pchp\Core\PhpString
     */
    public function serialize() {}

    /**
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

    /**
     * @return \Traversable
     */
    public function getIterator() {}

    /**
     * @param \Pchp\Core\PhpValue $input
     * @param int $flags
     * @param string $iterator_class
     * @return void
     */
    public function __construct($input, $flags = null, $iterator_class = null) {}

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
     * @return string
     */
    public function getIteratorClass() {}

    /**
     * @param string $iterator_class
     * @return void
     */
    public function setIteratorClass($iterator_class) {}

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
     * @param \Pchp\Core\PhpValue $value
     * @return void
     */
    public function append($value) {}

    /**
     * @param \Pchp\Core\PhpValue $input
     * @return \Pchp\Core\PhpValue
     */
    public function exchangeArray($input) {}

    /**
     * @return \Pchp\Core\PhpArray
     */
    public function getArrayCopy() {}

    /**
     * @return void
     */
    public function asort() {}

    /**
     * @return void
     */
    public function ksort() {}

    /**
     * @return void
     */
    public function natcasesort() {}

    /**
     * @return void
     */
    public function natsort() {}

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
     * Creates an enumerator used in foreach statement.
     * @param bool $aliasedValues Whether the values returned by enumerator are assigned by reference.
     * @param \System\RuntimeTypeHandle $caller Type of the class in whose context the caller operates.
     * @return \Pchp\Core\IPhpEnumerator The dictionary enumerator.
     */
    public function GetForeachEnumerator($aliasedValues, $caller) {}

}
