<?php
declare(strict_types=1);

namespace Pchp\Library\Spl;

/**
 * Stub generated from .NET type Pchp.Library.Spl.SplPriorityQueue
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The SplPriorityQueue class provides the main functionalities of a prioritized queue, implemented using a max heap.
 */
class SplPriorityQueue implements \Iterator, \Pchp\Library\Spl\Countable
{
    /**
     * @return void
     */
    public function __construct() {}

    /**
     * @param \Pchp\Core\PhpValue $priority1
     * @param \Pchp\Core\PhpValue $priority2
     * @return int
     */
    public function compare($priority1, $priority2) {}

    /**
     * @return int
     */
    public function count() {}

    /**
     * @return \Pchp\Core\PhpValue
     */
    public function current() {}

    /**
     * @return \Pchp\Core\PhpValue
     */
    public function extract() {}

    /**
     * @return int
     */
    public function getExtractFlags() {}

    /**
     * @param \Pchp\Core\PhpValue $value
     * @param \Pchp\Core\PhpValue $priority
     * @return void
     */
    public function insert($value, $priority) {}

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
     * @param int $flags
     * @return void
     */
    public function setExtractFlags($flags) {}

    /**
     * @return \Pchp\Core\PhpValue
     */
    public function top() {}

    /**
     * @return bool
     */
    public function valid() {}

}
