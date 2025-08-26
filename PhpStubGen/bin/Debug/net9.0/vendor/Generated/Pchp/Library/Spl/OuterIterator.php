<?php
declare(strict_types=1);

namespace Pchp\Library\Spl;

/**
 * Stub generated from .NET type Pchp.Library.Spl.OuterIterator
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Classes implementing OuterIterator can be used to iterate over iterators.
 */
interface OuterIterator extends \Iterator
{
    /**
     * Returns the inner iterator for the current iterator entry.
     * @return \Iterator The inner  for the current entry.
     */
    public function getInnerIterator();

}
