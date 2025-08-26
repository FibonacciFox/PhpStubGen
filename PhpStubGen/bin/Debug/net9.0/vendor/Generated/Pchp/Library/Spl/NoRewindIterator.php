<?php
declare(strict_types=1);

namespace Pchp\Library\Spl;

/**
 * Stub generated from .NET type Pchp.Library.Spl.NoRewindIterator
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * This iterator cannot be rewound.
 */
class NoRewindIterator extends \Pchp\Library\Spl\IteratorIterator
{
    /**
     * Prevents the rewind operation on the inner iterator.
     * @return void
     */
    public function rewind() {}

}
