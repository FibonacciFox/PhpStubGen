<?php
declare(strict_types=1);

namespace FluentFTP\Helpers;

/**
 * Stub generated from .NET type FluentFTP.Helpers.Strings
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Extension methods related to FTP tasks
 */
abstract class Strings
{
    /**
     * Checks if every character in the string is whitespace, or the string is null.
     * @param string $value
     * @return bool
     */
    public static function IsNullOrWhiteSpace($value) {}

    /**
     * Checks if the string is null or 0 length.
     * @param string $value
     * @return bool
     */
    public static function IsBlank($value) {}

    /**
     * Join the given strings by a delimiter.
     * @param array $values
     * @param string $delimiter
     * @return string
     */
    public static function Join($values, $delimiter) {}

    /**
     * Adds a prefix to the given strings, returns a new array.
     * @param array $values
     * @param string $prefix
     * @param bool $trim
     * @return array
     */
    public static function AddPrefix($values, $prefix, $trim = null) {}

    /**
     * Ensure a string has the given prefix
     * @param string $text
     * @param string $prefix
     * @return string
     */
    public static function EnsurePrefix($text, $prefix) {}

    /**
     * Ensure a string has the given postfix
     * @param string $text
     * @param string $postfix
     * @return string
     */
    public static function EnsurePostfix($text, $postfix) {}

    /**
     * Remove a prefix from a string, only if it has the given prefix
     * @param string $text
     * @param string $prefix
     * @return string
     */
    public static function RemovePrefix($text, $prefix) {}

    /**
     * Remove a postfix from a string, only if it has the given postfix
     * @param string $text
     * @param string $postfix
     * @return string
     */
    public static function RemovePostfix($text, $postfix) {}

    /**
     * Escape a string into a valid C# string literal. Implementation from StackOverflow - https://stackoverflow.com/a/14087738
     * @param string $input
     * @return string
     */
    public static function EscapeStringLiteral($input) {}

    /**
     * Split into fields by splitting on tokens
     * @param string $str
     * @return array
     */
    public static function SplitString($str) {}

    /**
     * Checks if all the characters in this string are digits or dots
     * @param string $field
     * @return bool
     */
    public static function IsNumeric($field) {}

    /**
     * Checks if the string contains any of the given values
     * @param string $field
     * @param array $values
     * @param int $afterChar
     * @return bool
     */
    public static function ContainsAny($field, $values, $afterChar = null) {}

    /**
     * Checks if RexEx Pattern is valid
     * @param string $pattern
     * @return bool
     */
    public static function IsValidRegEx($pattern) {}

    /**
     * Checks if the reply contains any of the known error strings
     * @param string $reply
     * @param array $strings
     * @return bool
     */
    public static function IsKnownError($reply, $strings) {}

    /**
     * Checks if the string contains the given substring in a case-insensitive manner.
     * @param string $value
     * @param string $substring
     * @return bool
     */
    public static function ContainsCI($value, $substring) {}

    /**
     * Checks if the string starts with the given substring in a case-insensitive manner.
     * @param string $value
     * @param string $substring
     * @return bool
     */
    public static function StartsWithCI($value, $substring) {}

    /**
     * Checks if the string ends with the given substring in a case-insensitive manner.
     * @param string $value
     * @param string $substring
     * @return bool
     */
    public static function EndsWithCI($value, $substring) {}

}
