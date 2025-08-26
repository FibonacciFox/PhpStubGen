<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.StringUtils
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Utilities manipulating strings.
 */
abstract class StringUtils
{
    /**
     * @method string AddCSlashes(string $str, bool $singleQuotes, bool $doubleQuotes)
     * @method string AddCSlashes(string $str, bool $singleQuotes, bool $doubleQuotes, bool $nul)
     * @method int FirstDifferent(array $str1, int $startIndex1, string $str2, int $startIndex2, bool $ignoreCase)
     * @method bool IsAsciiString(string $str, int $start, int $length)
     */
    /**
     * Increments a string in a manner of Perl (and also PHP).
     * @param string $str The string to be incremented.
     * @return string The incremented string.
     */
    public static function Increment($str) {}

    /**
     * @param string $str
     * @return string
     */
    public static function AddCSlashes($str) {}

    /**
     * Escape characters in toExcape in given string with given escape character.
     * @param string $str String to escape
     * @param array $toEscape Characters to be escaped
     * @param \System\Char $escape Escape character
     * @return string Escaped string.
     */
    public static function EscapeStringCustom($str, $toEscape, $escape) {}

    /**
     * Strips slashes from a string.
     * @param string $str String.
     * @return string String where slashes are striped away. Slashed characters with special meaning ("\0") are replaced with their special value.
     */
    public static function StripCSlashes($str) {}

    /**
     * Adds slash before '\0' character and duplicates apostrophes.
     * @param string $str The string to add slashes in.
     * @return string The slashed string.
     */
    public static function AddDbSlashes($str) {}

    /**
     * Replaces slashed 0 with null character ('\0') and double apostrophe with single apostrophe.
     * @param string $str String.
     * @return string String with replaced characters.
     */
    public static function StripDbSlashes($str) {}

    /**
     * Converts a string of bytes into hexadecimal representation.
     * @param array $bytes The string of bytes.
     * @param string $separator The separator.
     * @return string Concatenation of hexadecimal values of bytes of  separated by .
     */
    public static function BinToHex($bytes, $separator) {}

    /**
     * Finds an index of the first character in which two specified strings differs.
     * @param string $str1 The first string.
     * @param string $str2 The second string.
     * @param bool $ignoreCase Whether to ignore case.
     * @return int The index of the character or the length of the shortest string one is substring of the other.
     */
    public static function FirstDifferent($str1, $str2, $ignoreCase) {}

    /**
     * @param string $str
     * @return bool
     */
    public static function IsAsciiString($str) {}

    /**
     * Checks whether given character is considered as a new line character.
     * @param \System\Char $ch
     * @return bool
     */
    public static function IsNewLineCharacter($ch) {}

    /**
     * Compare two strings ordinally (which is ok for ascii strings) case insensitively.
     * @param string $self First string.
     * @param string $str Second string.
     * @return bool True iff two given strings are equals when using .
     */
    public static function EqualsOrdinalIgnoreCase($self, $str) {}

    /**
     * Converts the specified character to uppercase. Changes only characters between 'a' and 'z'.
     * @param \System\Char $c
     * @return \System\Char
     */
    public static function ToUpperAsciiInvariant($c) {}

    /**
     * Character is ' ' or '\t'.
     * @param \System\Char $c
     * @return bool
     */
    public static function IsTabOrSpace($c) {}

    /**
     * Returns last character of string or -1 if empty
     * @param string $str String
     * @return int Last character of string or -1 if empty
     */
    public static function LastCharacter($str) {}

    /**
     * Counts characters within the string.
     * @param string $str
     * @param \System\Char $c
     * @return int
     */
    public static function CharsCount($str, $c) {}

    /**
     * Replaces specified portion of  by .
     * @param \System\Text\StringBuilder $str instance.
     * @param int $startIndex Where to start replacing.
     * @param int $length Amount of characters to replace.
     * @param string $replacement Replacement.
     * @return \System\Text\StringBuilder Reference to .
     */
    public static function Replace($str, $startIndex, $length, $replacement) {}

}
