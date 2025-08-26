<?php
declare(strict_types=1);

namespace Peachpie\Library\XmlDom;

/**
 * Stub generated from .NET type Peachpie.Library.XmlDom.DOMNodeList
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class DOMNodeList implements \Iterator, \ArrayAccess
{
    /**
     * @var int
     * The number of nodes in the list. The range of valid child node indices is 0 to length - 1 inclusive.
     */
    public $length;

    /**
     * Get number of nodes in the list. Alias to /
     * @return int
     */
    public function count() {}

    /**
     * Retrieves a node specified by an index.
     * @param int $index The index.
     * @return \Peachpie\Library\XmlDom\DOMNode The node or NULL if the  is invalid.
     */
    public function item($index) {}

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

}
