<?php
declare(strict_types=1);

namespace Pchp\Library\Spl;

/**
 * Stub generated from .NET type Pchp.Library.Spl.RecursiveCachingIterator
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class RecursiveCachingIterator extends \Pchp\Library\Spl\CachingIterator implements \Pchp\Library\Spl\RecursiveIterator
{
    /**
     * @param \Iterator $iterator
     * @param int $flags
     * @return void
     */
    public function __construct($iterator, $flags = null) {}

    /**
     * Return the inner iterator's children as a RecursiveCachingIterator.
     * @return \Pchp\Library\Spl\RecursiveIterator
     */
    public function getChildren() {}

    /**
     * Check whether the current element of the inner iterator has children.
     * @return bool
     */
    public function hasChildren() {}

}
