<?php
declare(strict_types=1);

namespace Pchp\Library;

/**
 * Stub generated from .NET type Pchp.Library.RegExpPosix
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class RegExpPosix
{
    /**
     * Splits string str to arrays of strings by regular expression pattern. Returned array contains max. limit elements. If there is more substrings in str, array contains only first limit-1 substrings and last element contains the whole rest of input string.
     * @param \Pchp\Core\Context $ctx
     * @param string $pattern Regular expression matching string delimiters.
     * @param string $str String to split according to regular expression.
     * @param int $limit Max number of elements in returned array.
     * @return \Pchp\Core\PhpArray Array of substrings.
     */
    public static function split($ctx, $pattern, $str, $limit = null) {}

    /**
     * Splits string str to arrays of strings by regular expression pattern in case insensitive way. Returned array contains max. limit elements. If there is more substrings in str, array contains only first limit-1 substrings and last element contains the whole rest of input string.
     * @param \Pchp\Core\Context $ctx
     * @param string $pattern Regular expression matching string delimiters.
     * @param string $str String to split according to regular expression.
     * @param int $limit Max number of elements in returned array.
     * @return \Pchp\Core\PhpArray Array of substrings.
     */
    public static function spliti($ctx, $pattern, $str, $limit = null) {}

}
