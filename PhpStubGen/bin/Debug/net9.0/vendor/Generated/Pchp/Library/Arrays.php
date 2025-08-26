<?php
declare(strict_types=1);

namespace Pchp\Library;

/**
 * Stub generated from .NET type Pchp.Library.Arrays
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Implements PHP array functions.
 */
abstract class Arrays
{
    /**
     * Retrieves the current entry and advances array intrinsic enumerator one item forward.
     * @param \Pchp\Core\PhpArray $arr The array which entry get and which intrinsic enumerator to advance.
     * @return \Pchp\Core\PhpArray The instance of (0 => key, 1 => value, "key" => key, "value" => value) where key and value are pointed by the enumerator before it is advanced or false if the enumerator has been behind the last item of before the call.
     */
    public static function each($arr) {}

}
