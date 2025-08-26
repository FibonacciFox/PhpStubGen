<?php
declare(strict_types=1);

namespace Pchp\Library;

/**
 * Stub generated from .NET type Pchp.Library.PCRE
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * .NET implementation of Perl-Compatible Regular Expressions.
 */
abstract class PCRE
{
    /**
     * @var string
     * PCRE version and release date
     */
    public static $PCRE_VERSION;

    /**
     * @return int
     */
    public static function preg_last_error() {}

    /**
     * @return string
     */
    public static function preg_last_error_msg() {}

    /**
     * Return array entries that match the pattern.
     * @param \Pchp\Core\Context $ctx Current context. Cannot be null.
     * @param string $pattern The pattern to search for.
     * @param \Pchp\Core\PhpArray $input The input array.
     * @param int $flags If set to , this function returns the elements of the input array that do not match the given pattern.
     * @return \Pchp\Core\PhpArray Returns an array indexed using the keys from the input array.
     */
    public static function preg_grep($ctx, $pattern, $input, $flags = null) {}

    /**
     * @param \Pchp\Core\Context $ctx
     * @param \Pchp\Core\PhpValue $pattern
     * @param \Pchp\Core\PhpValue $replacement
     * @param \Pchp\Core\PhpValue $subject
     * @param int $limit
     * @return \Pchp\Core\PhpValue
     */
    public static function preg_replace($ctx, $pattern, $replacement, $subject, $limit = null) {}

    /**
     * Perform a regular expression search and replace.
     * @param \Pchp\Core\Context $ctx
     * @param \Pchp\Core\PhpValue $pattern
     * @param \Pchp\Core\PhpValue $replacement
     * @param \Pchp\Core\PhpValue $subject
     * @param int $limit
     * @return \Pchp\Core\PhpValue
     */
    public static function preg_filter($ctx, $pattern, $replacement, $subject, $limit = null) {}

    /**
     * @param \Pchp\Core\Context $ctx
     * @param \Pchp\Core\PhpValue $pattern
     * @param \Pchp\Core\IPhpCallable $callback
     * @param \Pchp\Core\PhpValue $subject
     * @param int $limit
     * @return \Pchp\Core\PhpValue
     */
    public static function preg_replace_callback($ctx, $pattern, $callback, $subject, $limit = null) {}

    /**
     * @param \Pchp\Core\Context $ctx
     * @param \Pchp\Core\PhpArray $patterns_and_callbacks
     * @param \Pchp\Core\PhpValue $subject
     * @param int $limit
     * @return \Pchp\Core\PhpValue
     */
    public static function preg_replace_callback_array($ctx, $patterns_and_callbacks, $subject, $limit = null) {}

    /**
     * @param string $pattern
     * @param string $subject
     * @return int
     */
    public static function preg_match_all($pattern, $subject) {}

    /**
     * Perform a regular expression match.
     * @param string $pattern
     * @param string $subject
     * @return int
     */
    public static function preg_match($pattern, $subject) {}

    /**
     * Quote regular expression characters.
     * @param string $str The string to be escaped.
     * @param string $delimiter If the optional delimiter is specified, it will also be escaped. This is useful for escaping the delimiter that is required by the PCRE functions. The / is the most commonly used delimiter.
     * @return string
     */
    public static function preg_quote($str, $delimiter = null) {}

    /**
     * Splits  along boundaries matched by  and returns an array containing substrings.  specifies the maximum number of strings returned in the resulting array. If (limit-1) matches is found and there remain some characters to match whole remaining string is returned as the last element of the array.  Some flags may be specified.  means no empty strings will be in the resulting array.  adds also substrings matching the delimiter and  returns instead substrings the arrays containing appropriate substring at index 0 and the offset of this substring in original at index 1.
     * @param string $pattern Regular expression to match to boundaries.
     * @param string $subject String or string of bytes to split.
     * @param int $limit Max number of elements in the resulting array.
     * @param int $flags Flags affecting the returned array.
     * @return \Pchp\Core\PhpArray An array containing substrings.
     */
    public static function preg_split($pattern, $subject, $limit = null, $flags = null) {}

}
