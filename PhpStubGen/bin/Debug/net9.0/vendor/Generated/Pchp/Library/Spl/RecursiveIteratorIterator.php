<?php
declare(strict_types=1);

namespace Pchp\Library\Spl;

/**
 * Stub generated from .NET type Pchp.Library.Spl.RecursiveIteratorIterator
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class RecursiveIteratorIterator implements \Pchp\Library\Spl\OuterIterator
{
    /**
     * @param \Traversable $iterator
     * @param int $mode
     * @param int $flags
     * @return void
     */
    public function __construct($iterator, $mode = null, $flags = null) {}

    /**
     * @return void
     */
    public function beginIteration() {}

    /**
     * @return void
     */
    public function endIteration() {}

    /**
     * @return void
     */
    public function beginChildren() {}

    /**
     * @return void
     */
    public function endChildren() {}

    /**
     * @return void
     */
    public function nextElement() {}

    /**
     * @return \Pchp\Library\Spl\RecursiveIterator
     */
    public function callGetChildren() {}

    /**
     * @return bool
     */
    public function callHasChildren() {}

    /**
     * @return int
     */
    public function getDepth() {}

    /**
     * @return int
     */
    public function getMaxDepth() {}

    /**
     * @param int $max_depth
     * @return void
     */
    public function setMaxDepth($max_depth = null) {}

    /**
     * @param int $level
     * @return \Iterator
     */
    public function getSubIterator($level = null) {}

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
     * @param \Pchp\Core\Context $ctx
     * @param string $name
     * @param \Pchp\Core\PhpArray $arguments
     * @return \Pchp\Core\PhpValue
     */
    public function __call($ctx, $name, $arguments) {}

}
