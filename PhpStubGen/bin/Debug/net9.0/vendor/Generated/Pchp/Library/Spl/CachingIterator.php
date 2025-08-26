<?php
declare(strict_types=1);

namespace Pchp\Library\Spl;

/**
 * Stub generated from .NET type Pchp.Library.Spl.CachingIterator
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * This object supports cached iteration over another iterator.
 */
class CachingIterator extends \Pchp\Library\Spl\IteratorIterator implements \ArrayAccess, \Pchp\Library\Spl\Countable
{
    /**
     * @method void __construct(\Iterator $iterator, int $flags)
     */
    /**
     * @param \Traversable $iterator
     * @param string $classname
     * @return void
     */
    public function __construct($iterator, $classname = null) {}

    /**
     * Check whether the inner iterator has a valid next element.
     * @return bool TRUE on success or FALSE on failure.
     */
    public function hasNext() {}

    /**
     * Retrieve the contents of the cache.
     * @return \Pchp\Core\PhpArray An array containing the cache items.
     */
    public function getCache() {}

    /**
     * Get the bitmask of the flags used for this CachingIterator instance.
     * @return int
     */
    public function getFlags() {}

    /**
     * Set the flags for the CachingIterator object.
     * @param int $flags Bitmask of the flags to set.
     * @return void
     */
    public function setFlags($flags) {}

    /**
     * Return the string representation of the current element.
     * @return string
     */
    public function __toString() {}

    /**
     * @return string
     */
    public function ToString() {}

    /**
     * @return \Pchp\Core\PhpValue
     */
    public function current() {}

    /**
     * @return \Pchp\Core\PhpValue
     */
    public function key() {}

    /**
     * @return void
     */
    public function next() {}

    /**
     * @return void
     */
    public function rewind() {}

    /**
     * @param \Pchp\Core\PhpValue $offset
     * @return bool
     */
    public function offsetExists($offset) {}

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
     * @return int
     */
    public function count() {}

}
