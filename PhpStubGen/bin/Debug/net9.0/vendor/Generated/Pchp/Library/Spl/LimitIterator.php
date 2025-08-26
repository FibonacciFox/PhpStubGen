<?php
declare(strict_types=1);

namespace Pchp\Library\Spl;

/**
 * Stub generated from .NET type Pchp.Library.Spl.LimitIterator
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * This abstract iterator filters out unwanted values. This class should be extended to implement custom iterator filters.
 */
class LimitIterator extends \Pchp\Library\Spl\IteratorIterator
{
    /**
     * @method void __construct(\Traversable $iterator, int $offset, int $count)
     */
    /**
     * @param \Traversable $iterator
     * @param string $classname
     * @return void
     */
    public function __construct($iterator, $classname = null) {}

    /**
     * @return void
     */
    public function rewind() {}

    /**
     * @return void
     */
    public function next() {}

    /**
     * @return int
     */
    public function getPosition() {}

    /**
     * @param int $position
     * @return int
     */
    public function seek($position) {}

}
