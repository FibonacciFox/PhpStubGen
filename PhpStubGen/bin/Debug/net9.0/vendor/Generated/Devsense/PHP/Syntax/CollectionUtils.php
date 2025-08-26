<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.CollectionUtils
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A few useful methods working with collections.
 */
abstract class CollectionUtils
{
    /**
     * Determines whether a specified collection of strings contains a string.
     * @param \System\Collections\IEnumerable $collection The enumerable collection of strings.
     * @param string $str The string to search for.
     * @param bool $ignoreCase Whether to compare case-insensitively.
     * @return bool Whether the collection contains .
     */
    public static function ContainsString($collection, $str, $ignoreCase) {}

    /**
     * Returns an index of the last set bit in a bitmap.
     * @param \System\Collections\BitArray $bitmap The bitmap to search in.
     * @return int The index of the last bit which is set.
     */
    public static function GetLastSet($bitmap) {}

}
