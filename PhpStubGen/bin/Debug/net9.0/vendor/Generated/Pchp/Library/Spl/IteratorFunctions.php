<?php
declare(strict_types=1);

namespace Pchp\Library\Spl;

/**
 * Stub generated from .NET type Pchp.Library.Spl.IteratorFunctions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class IteratorFunctions
{
    /**
     * Count the elements in an iterator.
     * @param \Iterator $iterator
     * @return int
     */
    public static function iterator_count($iterator) {}

    /**
     * Copy the elements of an iterator into an array.
     * @param \Traversable $iterator The iterator being copied.
     * @param bool $use_keys Whether to use the iterator element keys as index.
     * @return \Pchp\Core\PhpArray An array containing the elements of the iterator.
     */
    public static function iterator_to_array($iterator, $use_keys = null) {}

    /**
     * Calls a function for every element in an iterator.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param \Iterator $iterator The class to iterate over.
     * @param \Pchp\Core\IPhpCallable $function The callback function to call on every element. Note: The function must return TRUE in order to continue iterating over the iterator.
     * @param \Pchp\Core\PhpArray $args Arguments to pass to the callback function.
     * @return int The iteration count.
     */
    public static function iterator_apply($ctx, $iterator, $function, $args = null) {}

}
