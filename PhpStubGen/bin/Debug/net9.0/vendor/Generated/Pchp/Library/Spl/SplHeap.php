<?php
declare(strict_types=1);

namespace Pchp\Library\Spl;

/**
 * Stub generated from .NET type Pchp.Library.Spl.SplHeap
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The SplHeap class provides the main functionalities of a Heap.
 */
abstract class SplHeap implements \Iterator, \Pchp\Library\Spl\Countable
{
    /**
     * @return void
     */
    public function __construct() {}

    /**
     * @return int
     */
    public function count() {}

    /**
     * Gets the current top of the heap
     * @return \Pchp\Core\PhpValue value on top of the heap
     */
    public function current() {}

    /**
     * Gets the current top of the heap, and removes it
     * @return \Pchp\Core\PhpValue value on top of the heap
     */
    public function extract() {}

    /**
     * @param \Pchp\Core\PhpValue $value
     * @return void
     */
    public function insert($value) {}

    /**
     * @return bool
     */
    public function isCorrupted() {}

    /**
     * @return bool
     */
    public function isEmpty() {}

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
    public function recoverFromCorruption() {}

    /**
     * @return void
     */
    public function rewind() {}

    /**
     * @return \Pchp\Core\PhpValue
     */
    public function top() {}

    /**
     * @return bool
     */
    public function valid() {}

}
