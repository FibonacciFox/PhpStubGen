<?php
declare(strict_types=1);

namespace Pchp\Library\Spl;

/**
 * Stub generated from .NET type Pchp.Library.Spl.RecursiveFilterIterator
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * This abstract iterator filters out unwanted values for a RecursiveIterator. This class should be extended to implement custom filters.
 */
abstract class RecursiveFilterIterator extends \Pchp\Library\Spl\FilterIterator implements \Pchp\Library\Spl\RecursiveIterator
{
    /**
     * @param \Traversable $iterator
     * @param string $classname
     * @return void
     */
    public function __construct($iterator, $classname = null) {}

    /**
     * @return \Pchp\Library\Spl\RecursiveFilterIterator
     */
    public function getChildren() {}

    /**
     * @return bool
     */
    public function hasChildren() {}

}
