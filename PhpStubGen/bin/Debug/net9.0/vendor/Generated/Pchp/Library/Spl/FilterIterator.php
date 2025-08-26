<?php
declare(strict_types=1);

namespace Pchp\Library\Spl;

/**
 * Stub generated from .NET type Pchp.Library.Spl.FilterIterator
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * This abstract iterator filters out unwanted values. This class should be extended to implement custom iterator filters.
 */
abstract class FilterIterator extends \Pchp\Library\Spl\IteratorIterator
{
    /**
     * @return void
     */
    public function rewind() {}

    /**
     * @return void
     */
    public function next() {}

    /**
     * Returns whether the current element of the iterator is acceptable through this filter.
     * @return bool
     */
    public function accept() {}

}
