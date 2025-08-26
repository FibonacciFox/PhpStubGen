<?php
declare(strict_types=1);

namespace Pchp\Library\Spl;

/**
 * Stub generated from .NET type Pchp.Library.Spl.IteratorIterator
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * This iterator wrapper allows the conversion of anything that is Traversable into an Iterator. It is important to understand that most classes that do not implement Iterators have reasons as most likely they do not allow the full Iterator feature set.
 */
class IteratorIterator implements \Pchp\Library\Spl\OuterIterator
{
    /**
     * @param \Traversable $iterator
     * @param string $classname
     * @return void
     */
    public function __construct($iterator, $classname = null) {}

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
