<?php
declare(strict_types=1);

namespace Pchp\Library\Spl;

/**
 * Stub generated from .NET type Pchp.Library.Spl.RecursiveIterator
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Classes implementing RecursiveIterator can be used to iterate over iterators recursively.
 */
interface RecursiveIterator extends \Iterator
{
    /**
     * Returns an iterator for the current iterator entry.
     * @return \Pchp\Library\Spl\RecursiveIterator An  for the current entry.
     */
    public function getChildren();

    /**
     * Returns if an iterator can be created for the current entry.
     * @return bool Returns TRUE if the current entry can be iterated over, otherwise returns FALSE.
     */
    public function hasChildren();

}
