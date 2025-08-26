<?php
declare(strict_types=1);

namespace Pchp\Library\Spl;

/**
 * Stub generated from .NET type Pchp.Library.Spl.SeekableIterator
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The Seekable iterator.
 */
interface SeekableIterator extends \Iterator
{
    /**
     * Seeks to a given position in the iterator.
     * @param int $position
     * @return void
     */
    public function seek($position);

}
