<?php
declare(strict_types=1);

namespace Pchp\Core\Text;

/**
 * Stub generated from .NET type Pchp.Core.Text.PhpStringExtension
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * operations.
 */
abstract class PhpStringExtension
{
    /**
     * @method \Pchp\Core\PhpString Substring(\Pchp\Core\PhpString $str, int $startIndex, int $length)
     */
    /**
     * Gets first characters ord.
     * @param \Pchp\Core\PhpString $str
     * @return int
     */
    public static function Ord($str) {}

    /**
     * Gets substring of this instance. The operation safely maintains single byte and unicode characters, and reuses existing underlaying chunks of text.
     * @param \Pchp\Core\PhpString $str
     * @param int $startIndex
     * @return \Pchp\Core\PhpString
     */
    public static function Substring($str, $startIndex) {}

    /**
     * Creates a new string with reversed order of characters.
     * @param \Pchp\Core\PhpString $str
     * @return \Pchp\Core\PhpString
     */
    public static function Reverse($str) {}

}
