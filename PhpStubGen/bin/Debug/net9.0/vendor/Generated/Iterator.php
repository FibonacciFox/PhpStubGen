<?php
declare(strict_types=1);

/**
 * Stub generated from .NET type Iterator
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Interface for external iterators or objects that can iterate themselves internally.
 */
interface Iterator extends \Traversable
{
    /**
     * Rewinds the iterator to the first element.
     * @return void
     */
    public function rewind();

    /**
     * Moves forward to next element.
     * @return void
     */
    public function next();

    /**
     * Checks if there is a current element after calls to  or .
     * @return bool bool.
     */
    public function valid();

    /**
     * Returns the key of the current element.
     * @return \Pchp\Core\PhpValue
     */
    public function key();

    /**
     * Returns the current element (value).
     * @return \Pchp\Core\PhpValue
     */
    public function current();

}
