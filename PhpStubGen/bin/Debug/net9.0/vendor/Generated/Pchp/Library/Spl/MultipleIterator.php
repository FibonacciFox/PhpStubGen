<?php
declare(strict_types=1);

namespace Pchp\Library\Spl;

/**
 * Stub generated from .NET type Pchp.Library.Spl.MultipleIterator
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * An Iterator that sequentially iterates over all attached iterators.
 */
class MultipleIterator implements \Iterator
{
    /**
     * @method void attachIterator(\Iterator $iter, \Pchp\Core\PhpValue $info)
     */
    /**
     * @param \Pchp\Core\Context $ctx
     * @param int $flags
     * @return void
     */
    public function __construct($ctx, $flags = null) {}

    /**
     * Gets information about the flags.
     * @return int
     */
    public function getFlags() {}

    /**
     * Sets flags.
     * @param int $flags
     * @return void
     */
    public function setFlags($flags) {}

    /**
     * Attaches iterator information.
     * @param \Iterator $iter The new iterator to attach.
     * @return void
     */
    public function attachIterator($iter) {}

    /**
     * Detaches an iterator.
     * @param \Iterator $iter
     * @return void
     */
    public function detachIterator($iter) {}

    /**
     * Checks if an iterator is attached or not.
     * @param \Iterator $iter
     * @return bool
     */
    public function containsIterator($iter) {}

    /**
     * Gets the number of attached iterator instances.
     * @return int
     */
    public function countIterators() {}

    /**
     * Rewinds all attached iterator instances.
     * @return void
     */
    public function rewind() {}

    /**
     * Checks the validity of sub iterators.
     * @return bool
     */
    public function valid() {}

    /**
     * Moves all attached iterator instances forward.
     * @return void
     */
    public function next() {}

    /**
     * Get the registered iterator instances  result.
     * @return \Pchp\Core\PhpValue An array of all registered iterator instances, or FALSE if no sub iterator is attached.
     */
    public function key() {}

    /**
     * Get the registered iterator instances  result.
     * @return \Pchp\Core\PhpValue An array containing the current values of each attached iterator, or FALSE if no iterators are attached.
     */
    public function current() {}

}
