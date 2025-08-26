<?php
declare(strict_types=1);

namespace Pchp\Library\Spl;

/**
 * Stub generated from .NET type Pchp.Library.Spl.AppendIterator
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * An Iterator that iterates over several iterators one after the other.
 */
class AppendIterator extends \Pchp\Library\Spl\IteratorIterator
{
    /**
     * @param \Pchp\Core\Context $ctx
     * @return void
     */
    public function __construct($ctx) {}

    /**
     * @param \Iterator $iterator
     * @return void
     */
    public function append($iterator) {}

    /**
     * This method gets the ArrayIterator that is used to store the iterators added with .
     * @return \Pchp\Library\Spl\ArrayIterator
     */
    public function getArrayIterator() {}

    /**
     * @return int
     */
    public function getIteratorIndex() {}

    /**
     * @return \Iterator
     */
    public function getInnerIterator() {}

    /**
     * @return void
     */
    public function rewind() {}

    /**
     * @return void
     */
    public function next() {}

    /**
     * @return \Pchp\Core\PhpValue
     */
    public function current() {}

    /**
     * @return \Pchp\Core\PhpValue
     */
    public function key() {}

    /**
     * @return bool
     */
    public function valid() {}

}
