<?php
declare(strict_types=1);

namespace Pchp\Core\Utilities;

/**
 * Stub generated from .NET type Pchp.Core.Utilities.StringUtils
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class StringUtils
{
    /**
     * @param string $str1
     * @param string $str2
     * @return bool
     */
    public static function EqualsOrdinalIgnoreCase($str1, $str2) {}

    /**
     * Converts a string of bytes into hexadecimal representation.
     * @param array $bytes The string of bytes.
     * @param string $separator The separator.
     * @return string Concatenation of hexadecimal values of bytes of  separated by .
     */
    public static function BinToHex($bytes, $separator = null) {}

    /**
     * Gets last string character or \0 if the given string is null or empty.
     * @param string $str
     * @return \System\Char
     */
    public static function LastChar($str) {}

    /**
     * Most efficient way of searching for index of a substring ordinarily.
     * @param string $source The string to search.
     * @param string $value The string to locate within .
     * @param int $startIndex The zero-based starting index of the search.
     * @param int $count The number of elements in the section to search.
     * @return int The zero-based index of the first occurrence of  within the section of that starts at and contains the number of elements specified by, if found; otherwise, -1.
     */
    public static function IndexOfOrdinal($source, $value, $startIndex, $count) {}

    /**
     * Reverses given string.
     * @param string $str
     * @return string
     */
    public static function Reverse($str) {}

}
