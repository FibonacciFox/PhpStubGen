<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.CaseInsensitiveComparison
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Case-insensitive operations (mostly comparison) on unicode strings.
 */
abstract class CaseInsensitiveComparison
{
    /**
     * @var \System\StringComparer
     * Returns a StringComparer that compares strings according to Unicode rules for case-insensitive identifier comparison (lower-case mapping).
     */
    public static $Comparer;

    /**
     * @method string ToLower(string $value)
     * @method void ToLower(\System\Text\StringBuilder $builder)
     */
    /**
     * ToLower implements the Unicode lowercase mapping as described in ftp://ftp.unicode.org/Public/UNIDATA/UnicodeData.txt. VB uses these mappings for case-insensitive comparison.
     * @param \System\Char $c
     * @return \System\Char If  is upper case, then this returns its Unicode lower case equivalent. Otherwise,  is returned unmodified.
     */
    public static function ToLower($c) {}

    /**
     * Determines if two strings are equal according to Unicode rules for case-insensitive identifier comparison (lower-case mapping).
     * @param string $left First identifier to compare
     * @param string $right Second identifier to compare
     * @return bool true if the identifiers should be considered the same.
     */
    public static function Equals($left, $right) {}

    /**
     * Determines if the string 'value' end with string 'possibleEnd'.
     * @param string $value
     * @param string $possibleEnd
     * @return bool
     */
    public static function EndsWith($value, $possibleEnd) {}

    /**
     * Determines if the string 'value' starts with string 'possibleStart'.
     * @param string $value
     * @param string $possibleStart
     * @return bool
     */
    public static function StartsWith($value, $possibleStart) {}

    /**
     * Compares two strings according to the Unicode rules for case-insensitive identifier comparison (lower-case mapping).
     * @param string $left First identifier to compare
     * @param string $right Second identifier to compare
     * @return int -1 if  < , 1 if  > , 0 if they are equal.
     */
    public static function Compare($left, $right) {}

    /**
     * Gets a case-insensitive hash code for Unicode identifiers.
     * @param string $value identifier to get the hash code for
     * @return int The hash code for the given identifier
     */
    public static function GetHashCode($value) {}

}
