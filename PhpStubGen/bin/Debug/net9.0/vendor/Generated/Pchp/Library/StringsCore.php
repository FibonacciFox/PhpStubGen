<?php
declare(strict_types=1);

namespace Pchp\Library;

/**
 * Stub generated from .NET type Pchp.Library.StringsCore
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class StringsCore
{
    /**
     * Returns the length of a string.
     * @param \Pchp\Core\PhpString $str
     * @return int
     */
    public static function strlen($str) {}

    /**
     * Compares two specified strings, honoring their case, using culture invariant comparison.
     * @param string $str1 A string.
     * @param string $str2 A string.
     * @return int Returns -1 if  is less than ; +1 if  is greater than , and 0 if they are equal.
     */
    public static function strcmp($str1, $str2) {}

    /**
     * Compares two specified strings, ignoring their case, using culture invariant comparison.
     * @param string $str1 A string.
     * @param string $str2 A string.
     * @return int Returns -1 if  is less than ; +1 if  is greater than , and 0 if they are equal.
     */
    public static function strcasecmp($str1, $str2) {}

    /**
     * Compares parts of two specified strings, honoring their case, using culture invariant comparison.
     * @param string $str1 The lesser string.
     * @param string $str2 The greater string.
     * @param int $len The upper limit of the length of parts to be compared.
     * @return \Pchp\Core\PhpValue Returns -1 if  is less than ; +1 if  is greater than , and 0 if they are equal.
     */
    public static function strncmp($str1, $str2, $len) {}

    /**
     * Compares parts of two specified strings, honoring their case, using culture invariant comparison.
     * @param string $str1 A string.
     * @param string $str2 A string.
     * @param int $len The upper limit of the length of parts to be compared.
     * @return \Pchp\Core\PhpValue Returns -1 if  is less than ; +1 if  is greater than , and 0 if they are equal.
     */
    public static function strncasecmp($str1, $str2, $len) {}

}
