<?php
declare(strict_types=1);

namespace Pchp\Library;

/**
 * Stub generated from .NET type Pchp.Library.Strings
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class Strings
{
    /**
     * @method \Pchp\Core\PhpString sha1(array $str, bool $rawOutput)
     * @method \Pchp\Core\PhpValue count_chars(array $data, int $mode)
     * @method \Pchp\Core\PhpString join(\Pchp\Core\Context $ctx, \Pchp\Core\PhpValue $glue, \Pchp\Core\PhpValue $pieces)
     * @method \Pchp\Core\PhpString implode(\Pchp\Core\Context $ctx, \Pchp\Core\PhpValue $glue, \Pchp\Core\PhpValue $pieces)
     * @method string strtr(\Pchp\Core\Context $ctx, string $str, \Pchp\Core\PhpArray $replacePairs)
     * @method \Pchp\Core\PhpString substr_replace(\Pchp\Core\PhpString $subject, \Pchp\Core\PhpString $replacement, int $offset, int $length)
     * @method \Pchp\Core\PhpValue substr_replace(\Pchp\Core\Context $ctx, \Pchp\Core\PhpValue $subject, \Pchp\Core\PhpValue $replacement, \Pchp\Core\PhpValue $offset, \Pchp\Core\PhpValue $length)
     * @method string strip_tags(string $str, \Pchp\Core\PhpArray $allowableTags)
     * @method string nl2br(string $str, bool $isXHTML)
     * @method string strtok(\Pchp\Core\Context $ctx, string $str, string $delimiters)
     * @method string trim(string $str, string $whiteSpaceCharacters)
     * @method string ltrim(string $str, string $whiteSpaceCharacters)
     * @method string rtrim(string $str, string $whiteSpaceCharacters)
     * @method string chop(string $str, string $whiteSpaceCharacters)
     * @method string ucwords(string $str, string $delimiters)
     * @method int sscanf(string $str, string $format, \Pchp\Core\PhpAlias $arg, array $arguments)
     * @method string hebrev(string $str, int $maxCharactersPerLine)
     * @method string hebrevc(string $str, int $maxCharactersPerLine)
     * @method \Pchp\Core\PhpValue str_word_count(string $str, \Pchp\Library\Strings\WordCountResult $format, string $addWordChars)
     */
    /**
     * Calculates the crc32 polynomial of a string of bytes.
     * @param array $str The string of bytes to compute crc32 of.
     * @return int The CRC32 of .
     */
    public static function crc32($str) {}

    /**
     * Calculate the md5 hash of a string.
     * @param array $str Input string.
     * @param bool $raw_output If the optional raw_output is set to TRUE, then the md5 digest is instead returned in raw binary format with a length of 16.
     * @return \Pchp\Core\PhpString Returns the hash as a 32-character hexadecimal number.
     */
    public static function md5($str, $raw_output = null) {}

    /**
     * Calculates the md5 hash of a given file.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param string $filename The file name.
     * @param bool $raw_output If true, returns raw binary hash, otherwise returns hash as a sequence of hexadecimal numbers.
     * @return \Pchp\Core\PhpString MD5 of given  content.
     */
    public static function md5_file($ctx, $filename, $raw_output = null) {}

    /**
     * Calculate the SHA1 hash of a string of bytes.
     * @param \Pchp\Core\Context $ctx Runtime context used for unicode conversions. The string of bytes to compute SHA1 of. a sequence of hexadecimal numbers.
     * @param array $bytes
     * @return string md5 of .
     */
    public static function sha1($ctx, $bytes) {}

    /**
     * Calculates the SHA1 hash of a given file.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param string $filename The file name.
     * @param bool $raw_output If true, returns raw binary hash, otherwise returns hash as a sequence of hexadecimal numbers.
     * @return \Pchp\Core\PhpString SHA1 of  content.
     */
    public static function sha1_file($ctx, $filename, $raw_output = null) {}

    /**
     * Calculate the SHA256 hash of a string of bytes.
     * @param array $str The string of bytes to compute SHA1 of.
     * @param bool $raw_output If true, returns raw binary hash, otherwise returns hash as a sequence of hexadecimal numbers.
     * @return \Pchp\Core\PhpString md5 of .
     */
    public static function sha256($str, $raw_output = null) {}

    /**
     * Calculates the SHA256 hash of a given file.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param string $filename The file name.
     * @param bool $raw_output If true, returns raw binary hash, otherwise returns hash as a sequence of hexadecimal numbers.
     * @return \Pchp\Core\PhpString SHA1 of  content.
     */
    public static function sha256_file($ctx, $filename, $raw_output = null) {}

    /**
     * Get available password hashing algorithm IDs.
     * @return \Pchp\Core\PhpArray
     */
    public static function password_algos() {}

    /**
     * Creates a password hash
     * @param string $password The user's password.
     * @param \Pchp\Core\PhpValue $algo A password algorithm constant denoting the algorithm to use when hashing the password. 0 - Default, 1 - Blowfish, 2 - Argon2i, 3 - Argon2id
     * @param \Pchp\Core\PhpArray $opt See the password algorithm constants. If omitted, a random salt will be created and the default cost will be used.
     * @return \Pchp\Core\PhpValue Returns the hashed password, or FALSE on failure.
     */
    public static function password_hash($password, $algo, $opt = null) {}

    /**
     * Verifies that a password matches a hash.
     * @param string $password
     * @param string $hash
     * @return bool
     */
    public static function password_verify($password, $hash) {}

    /**
     * This function checks to see if the supplied hash implements the algorithm and options provided. If not, it is assumed that the hash needs to be rehashed.
     * @param string $hash A hash created by password_hash()
     * @param \Pchp\Core\PhpValue $algo A password algorithm constant denoting the algorithm to use when hashing the password. 0 - Default, 1 - Blowfish, 2 - Argon2i, 3 - Argon2id
     * @param \Pchp\Core\PhpArray $opt See the password algorithm constants. If omitted, a random salt will be created and the default cost will be used.
     * @return bool Returns TRUE if the hash should be rehashed to match the given algo and options, or FALSE otherwise.
     */
    public static function password_needs_rehash($hash, $algo, $opt = null) {}

    /**
     * When passed in a valid hash created by an algorithm supported by password_hash(), this function will return an array of information about that hash.
     * @param string $hash A hash created by password_hash().
     * @return \Pchp\Core\PhpArray Returns an associative array with three elements:algo, algoName, options
     */
    public static function password_get_info($hash) {}

    /**
     * One-way string hashing.
     * @param string $str
     * @param string $salt
     * @return string Returns the hashed string or a string that is shorter than 13 characters and is guaranteed to differ from the salt on failure.
     */
    public static function crypt($str, $salt) {}

    /**
     * Returns ASCII code of the first character of a string of bytes or 0 if string is empty.
     * @param \Pchp\Core\PhpString $string
     * @return int
     */
    public static function ord($string) {}

    /**
     * Converts ordinal number of character to a binary string containing that character.
     * @param int $bytevalue
     * @return \Pchp\Core\PhpString The character with  ASCII code.
     */
    public static function chr($bytevalue) {}

    /**
     * Converts a string into hexadecimal representation.
     * @param array $data The string to be converted.
     * @return string The concatenated two-characters long hexadecimal numbers each representing one character of .
     */
    public static function bin2hex($data) {}

    /**
     * Decodes a hexadecimally encoded binary string.
     * @param string $data
     * @return \Pchp\Core\PhpString
     */
    public static function hex2bin($data) {}

    /**
     * @param array $bytes
     * @param string $srcCharset
     * @param string $dstCharset
     * @return \Pchp\Core\PhpString
     */
    public static function convert_cyr_string($bytes, $srcCharset, $dstCharset) {}

    /**
     * Creates a histogram of byte occurrence in specified string of bytes.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param \Pchp\Core\PhpString $bytes Bytes to be processed.
     * @return \Pchp\Core\PhpArray The array of characters frequency.
     */
    public static function count_chars($ctx, $bytes) {}

    /**
     * Reverses the given string.
     * @param \Pchp\Core\PhpString $str The string to be reversed.
     * @return \Pchp\Core\PhpString The reversed string or empty string if  is null.
     */
    public static function strrev($str) {}

    /**
     * Finds a length of a segment consisting entirely of specified characters.
     * @param string $str The string to be searched in.
     * @param string $acceptedChars Accepted characters.
     * @param int $offset The relativized offset of the first item of the slice.
     * @param int $length The relativized length of the slice.
     * @return int The length of the substring consisting entirely of characters in  or zero if any argument is null. Search starts from absolutized (see  and takes at most absolutized  characters.
     */
    public static function strspn($str, $acceptedChars, $offset = null, $length = null) {}

    /**
     * Finds a length of a segment consisting entirely of any characters except for specified ones.
     * @param string $str The string to be searched in.
     * @param string $acceptedChars Accepted characters.
     * @param int $offset The relativized offset of the first item of the slice.
     * @param int $length The relativized length of the slice.
     * @return int The length of the substring consisting entirely of characters not in  or zero if any argument is null. Search starts from absolutized (see  and takes at most absolutized  characters.
     */
    public static function strcspn($str, $acceptedChars, $offset = null, $length = null) {}

    /**
     * Splits a string by string separators with limited resulting array size.
     * @param string $separator The substrings separator. Must not be empty.
     * @param string $string The string to be split.
     * @param int $limit The maximum number of elements in the resultant array. Zero value is treated in the same way as 1. If negative, then the number of separators found in the string + 1 is added to the limit.
     * @return \Pchp\Core\PhpArray The array of strings.
     */
    public static function explode($separator, $string, $limit = null) {}

    /**
     * Concatenates items of an array into a string separating them by a glue.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param \Pchp\Core\PhpArray $pieces The array to be impleded.
     * @return \Pchp\Core\PhpString The glued string.
     */
    public static function join($ctx, $pieces) {}

    /**
     * Concatenates items of an array into a string.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param \Pchp\Core\PhpArray $pieces The  to be imploded.
     * @return \Pchp\Core\PhpString The glued string.
     */
    public static function implode($ctx, $pieces) {}

    /**
     * Replaces specified characters in a string with another ones.
     * @param string $str A string where to do the replacement.
     * @param string $from Characters to be replaced.
     * @param string $to Characters to replace those in  with.
     * @return string A copy of  with all occurrences of each character in replaced by the corresponding character in .
     */
    public static function strtr($str, $from, $to) {}

    /**
     * Encodes a string by shifting every letter (a-z, A-Z) by 13 places in the alphabet.
     * @param string $str The string to be encoded.
     * @return string The string with characters rotated by 13 places.
     */
    public static function str_rot13($str) {}

    /**
     * Repeats a string.
     * @param \Pchp\Core\PhpString $str The input string, can be both binary and unicode.
     * @param int $count The number of times  should be repeated.
     * @return \Pchp\Core\PhpString The string where  is repeated  times.
     */
    public static function str_repeat($str, $count) {}

    /**
     * Count the number of substring occurrences.
     * @param string $haystack The string.
     * @param string $needle The substring.
     * @param int $offset The relativized offset of the first item of the slice. Zero if missing in overloads
     * @param int $length The relativized length of the slice. Infinity if missing in overloads.
     * @return int The number of  occurences in .
     */
    public static function substr_count($haystack, $needle, $offset = null, $length = null) {}

    /**
     * See .
     * @param string $subject
     * @param string $replacement
     * @param int $offset
     * @param int $length
     * @return string
     */
    public static function substr_replace($subject, $replacement, $offset, $length = null) {}

    /**
     * Compares substrings.
     * @param string $mainStr A string whose substring to compare with .
     * @param string $str The second operand of the comparison.
     * @param int $offset An offset in  where to start. Negative value means zero. Offsets beyond  means its length.
     * @param int $length A maximal number of characters to compare. Non-positive values means infinity.
     * @param bool $ignoreCase Whether to ignore case.
     * @return int
     */
    public static function substr_compare($mainStr, $str, $offset, $length = null, $ignoreCase = null) {}

    /**
     * Replaces all occurrences of the  string with the  string.
     * @param \Pchp\Core\Context $ctx
     * @param \Pchp\Core\PhpValue $search
     * @param \Pchp\Core\PhpValue $replace
     * @param \Pchp\Core\PhpValue $subject
     * @return \Pchp\Core\PhpValue
     */
    public static function str_replace($ctx, $search, $replace, $subject) {}

    /**
     * @param \Pchp\Core\Context $ctx
     * @param \Pchp\Core\PhpValue $search
     * @param \Pchp\Core\PhpValue $replace
     * @param \Pchp\Core\PhpValue $subject
     * @return \Pchp\Core\PhpValue
     */
    public static function str_ireplace($ctx, $search, $replace, $subject) {}

    /**
     * Randomly shuffles a string.
     * @param string $str The string to shuffle.
     * @return string One random permutation of .
     */
    public static function str_shuffle($str) {}

    /**
     * Converts a string to an array.
     * @param \Pchp\Core\Context $ctx Current context. Cannot be null.
     * @param \Pchp\Core\PhpString $string The string to split.
     * @param int $length Length of chunks  should be split into.
     * @return \Pchp\Core\PhpArray An array with keys being chunk indexes and values being chunks of length.
     */
    public static function str_split($ctx, $string, $length = null) {}

    /**
     * Converts a quoted-printable string into (an 8-bit) string.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param string $str The quoted-printable string.
     * @return string The 8-bit string corresponding to the decoded .
     */
    public static function quoted_printable_decode($ctx, $str) {}

    /**
     * Convert a 8 bit string to a quoted-printable string
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param string $str The input string.
     * @return string The quoted-printable string.
     */
    public static function quoted_printable_encode($ctx, $str) {}

    /**
     * Adds backslashes before characters depending on current configuration.
     * @param string $str Data to process.
     * @return string The string or string of bytes where some characters are preceded with the backslash character.
     */
    public static function addslashes($str) {}

    /**
     * Quote string with slashes in a C style.
     * @param string $str
     * @param string $mask
     * @return string
     */
    public static function addcslashes($str, $mask) {}

    /**
     * Adds backslashes before following characters: {'.', '\', '+', '*', '?', '[', '^', ']', '(', '$', ')'}
     * @param string $str The string to be processed.
     * @return string The string where said characters are backslashed.
     */
    public static function quotemeta($str) {}

    /**
     * Unquote string quoted with .
     * @param string $str The string to unquote.
     * @return string The unquoted string.
     */
    public static function stripslashes($str) {}

    /**
     * Returns a string with backslashes stripped off. Recognizes \a, \b, \f, \n, \r, \t, \v, \\, octal and hexadecimal representation.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param string $str The string to strip.
     * @return string The stripped string.
     */
    public static function stripcslashes($ctx, $str) {}

    /**
     * Converts special characters to HTML entities.
     * @param string $string The string to convert.
     * @param \Pchp\Library\Strings\QuoteStyle $flags Quote conversion.
     * @param string $encoding The character set used in conversion. This parameter is ignored.
     * @param bool $double_encode When double_encode is turned off PHP will not encode existing html entities, the default is to convert everything.
     * @return string The converted string.
     */
    public static function htmlspecialchars($string, $flags = null, $encoding = null, $double_encode = null) {}

    /**
     * Converts HTML entities (&amp;, &lt;, &gt;, and optionally &quot; and &#039;) in a specified string to the respective characters.
     * @param string $str The string to be converted.
     * @param \Pchp\Library\Strings\QuoteStyle $quoteStyle Which quote entities to convert.
     * @return string String with converted entities.
     */
    public static function htmlspecialchars_decode($str, $quoteStyle = null) {}

    /**
     * Converts special characters to HTML entities.
     * @param \Pchp\Core\PhpString $str The string to convert.
     * @param \Pchp\Library\Strings\QuoteStyle $quoteStyle Quote conversion.
     * @param string $charSet The character set used in conversion. This parameter is ignored.
     * @param bool $doubleEncode When it is turned off existing HTML entities will not be encoded. The default is to convert everything.
     * @return string The converted string.
     */
    public static function htmlentities($str, $quoteStyle = null, $charSet = null, $doubleEncode = null) {}

    /**
     * Returns the translation table used by  and .
     * @param \Pchp\Library\Strings\HtmlEntitiesTable $table Type of the table that should be returned.
     * @param \Pchp\Library\Strings\QuoteStyle $quote_style Quote conversion.
     * @return \Pchp\Core\PhpArray The table.
     */
    public static function get_html_translation_table($table, $quote_style = null) {}

    /**
     * Converts all HTML entities to their applicable characters.
     * @param \Pchp\Core\PhpString $str The string to convert.
     * @param \Pchp\Library\Strings\QuoteStyle $quote_style Quote conversion.
     * @param string $encoding The character set used in conversion.
     * @return string The converted string.
     */
    public static function html_entity_decode($str, $quote_style = null, $encoding = null) {}

    /**
     * Strips HTML and PHP tags from a string.
     * @param string $str The string to strip tags from.
     * @param string $allowableTags Tags which should not be stripped in the following format: <tag1><tag2><tag3>.
     * @return string The result.
     */
    public static function strip_tags($str, $allowableTags = null) {}

    /**
     * Inserts HTML line breaks before all newlines in a string.
     * @param string $str The input string.
     * @return string The output string.
     */
    public static function nl2br($str) {}

    /**
     * Splits a string into chunks of a specified length separated by a specified string.
     * @param string $str The string to split.
     * @param int $chunkLength The chunk length.
     * @param string $endOfChunk The chunk separator.
     * @return string is also appended after the last chunk.
     */
    public static function chunk_split($str, $chunkLength = null, $endOfChunk = null) {}

    /**
     * Calculates the soundex key of a string.
     * @param string $str The string to calculate soundex key of.
     * @return string The soundex key of .
     */
    public static function soundex($str) {}

    /**
     * Calculates the metaphone key of a string.
     * @param string $text The string to calculate metaphone key of.
     * @return string The metaphone key of .
     */
    public static function metaphone($text) {}

    /**
     * Calculates the Levenshtein distance between two strings given the cost of insert, replace and delete operations.
     * @param string $src The first string.
     * @param string $dst The second string.
     * @param int $insertCost Cost of the insert operation.
     * @param int $replaceCost Cost of the replace operation.
     * @param int $deleteCost Cost of the delete operation.
     * @return int The Levenshtein distance between  and  or -1 if any of the strings is longer than 255 characters.
     */
    public static function levenshtein($src, $dst, $insertCost = null, $replaceCost = null, $deleteCost = null) {}

    /**
     * Calculates the similarity between two strings.
     * @param string $first The first string.
     * @param string $second The second string.
     * @return int The number of matching characters in both strings.
     */
    public static function similar_text($first, $second) {}

    /**
     * Splits a string into tokens using given set of delimiter characters. Tokenizes the string that was passed to a previous call of the two-parameter version.
     * @param \Pchp\Core\Context $ctx Current runtime context.
     * @param string $delimiters Set of delimiters.
     * @return string The next token or a null reference.
     */
    public static function strtok($ctx, $delimiters) {}

    /**
     * Strips whitespace characters from the beginning and end of a string.
     * @param string $str The string to trim.
     * @return string The trimmed string.
     */
    public static function trim($str) {}

    /**
     * Strips whitespace characters from the beginning of a string.
     * @param string $str The string to trim.
     * @return string The trimmed string.
     */
    public static function ltrim($str) {}

    /**
     * Strips whitespace characters from the end of a string.
     * @param string $str The string to trim.
     * @return string The trimmed string.
     */
    public static function rtrim($str) {}

    /**
     * Strips whitespace characters from the end of a string.
     * @param string $str The string to trim.
     * @return string The trimmed string.
     */
    public static function chop($str) {}

    /**
     * Makes a string's first character uppercase.
     * @param string $str The input string.
     * @return string with the first character converted to uppercase.
     */
    public static function ucfirst($str) {}

    /**
     * Returns a string with the first character of str , lowercased if that character is alphabetic. Note that 'alphabetic' is determined by the current locale. For instance, in the default "C" locale characters such as umlaut-a (ä) will not be converted.
     * @param string $str The input string.
     * @return string Returns the resulting string.
     */
    public static function lcfirst($str) {}

    /**
     * Makes the first character of each word in a string uppercase.
     * @param string $str The input string.
     * @return string with the first character of each word in a string converted to uppercase.
     */
    public static function ucwords($str) {}

    /**
     * Returns a formatted string.
     * @param \Pchp\Core\Context $ctx Current runtime context.
     * @param string $format The format string. For details, see PHP manual.
     * @param array $arguments The arguments. See PHP manual for details. Besides, a type specifier "%C" is applicable. It converts an integer value to Unicode character.
     * @return string The formatted string.
     */
    public static function sprintf($ctx, $format, $arguments) {}

    /**
     * Returns a formatted string.
     * @param \Pchp\Core\Context $ctx Current runtime context.
     * @param string $format The format string. For details, see PHP manual.
     * @param \Pchp\Core\PhpArray $arguments The arguments.
     * @return string The formatted string on success, or false if there is less arguments than expected by formatting string.
     */
    public static function vsprintf($ctx, $format, $arguments) {}

    /**
     * Parses input from a string according to a format.
     * @param string $str The string to be parsed.
     * @param string $format The format. See sscanf C function for details.
     * @return \Pchp\Core\PhpArray A new instance of  containing parsed values indexed by integers starting from 0.
     */
    public static function sscanf($str, $format) {}

    /**
     * Wraps a string to a specified number of characters using a specified string as the break string.
     * @param string $str The string to word-wrap.
     * @param int $width The desired line length.
     * @param string $break The break string.
     * @param bool $cut If true, words longer than  will be cut so that no line is longer than .
     * @return string The word-wrapped string.
     */
    public static function wordwrap($str, $width = null, $break = null, $cut = null) {}

    /**
     * Formats a number with grouped thousands, with given number of decimals, with given decimal point string and with given thousand separator.
     * @param float $number The number to format.
     * @param int $num_decimal_places The number of decimals within range 0 to 99.
     * @param string $dec_separator The string to separate integer part and decimals.
     * @param string $thousands_separator The character to separate groups of thousands. Only the first character of  is used.
     * @return string String representation of the number with  decimals with  in front, and with  between every group of thousands.
     */
    public static function number_format($number, $num_decimal_places = null, $dec_separator = null, $thousands_separator = null) {}

    /**
     * Not supported.
     * @param string $format
     * @param float $number
     * @return string
     */
    public static function money_format($format, $number) {}

    /**
     * Converts logical Hebrew text to visual text.
     * @param string $str The string to convert.
     * @return string The converted string.
     */
    public static function hebrev($str) {}

    /**
     * Converts logical Hebrew text to visual text and also converts new lines '\n' to "<br/>".
     * @param string $str The string to convert.
     * @return string The converted string.
     */
    public static function hebrevc($str) {}

    /**
     * Compares two strings using the natural ordering.
     * @param string $x
     * @param string $y
     * @return int
     */
    public static function strnatcmp($x, $y) {}

    /**
     * Compares two strings using the natural ordering. Ignores the case.
     * @param string $x
     * @param string $y
     * @return int
     */
    public static function strnatcasecmp($x, $y) {}

    /**
     * Pads a string to certain length with another string.
     * @param string $str The string to pad.
     * @param int $totalWidth Desired length of the returned string.
     * @param string $paddingString The string to use as the pad.
     * @param \Pchp\Library\Strings\PaddingType $paddingType Specifies whether the padding should be done on the left, on the right, or on both sides of .
     * @return string padded with .
     */
    public static function str_pad($str, $totalWidth, $paddingString = null, $paddingType = null) {}

    /**
     * Counts the number of words inside a string.
     * @param string $str The string containing words to count.
     * @return int Then number of words inside .
     */
    public static function str_word_count($str) {}

    /**
     * Retrieves the index of the first occurrence of the  in the . The search starts at the specified character position.
     * @param string $haystack The string to search in.
     * @param \Pchp\Core\PhpValue $needle The string or the ordinal value of character to search for. If non-string is passed as a needle then it is converted to an integer (modulo 256) and the character with such ordinal value (relatively to the current encoding set in the configuration) is searched.
     * @param int $offset The position where to start searching. Should be between 0 and a length of the  including.
     * @return int Non-negative integer on success, -1 otherwise.
     */
    public static function strpos($haystack, $needle, $offset = null) {}

    /**
     * Retrieves the index of the first occurrence of the  in the (case insensitive).
     * @param string $haystack
     * @param \Pchp\Core\PhpValue $needle
     * @param int $offset
     * @return int
     */
    public static function stripos($haystack, $needle, $offset = null) {}

    /**
     * Retrieves the index of the last occurrence of the  in the . The search starts at the specified character position.
     * @param string $haystack The string to search in.
     * @param \Pchp\Core\PhpValue $needle The string or the ordinal value of character to search for. If non-string is passed as a needle then it is converted to an integer (modulo 256) and the character with such ordinal value (relatively to the current encoding set in the configuration) is searched.
     * @param int $offset The position where to start searching (is non-negative) or a negative number of characters prior the end where to stop searching (if negative).
     * @return int Non-negative integer on success, -1 otherwise.
     */
    public static function strrpos($haystack, $needle, $offset = null) {}

    /**
     * Retrieves the index of the last occurrence of the  in the (case insensitive).
     * @param string $haystack
     * @param \Pchp\Core\PhpValue $needle
     * @param int $offset
     * @return int
     */
    public static function strripos($haystack, $needle, $offset = null) {}

    /**
     * Checks if a string is contained in another string.
     * @param string $haystack
     * @param string $needle
     * @return bool
     */
    public static function str_contains($haystack, $needle) {}

    /**
     * Checks if a string starts with another string.
     * @param string $haystack
     * @param string $needle
     * @return bool
     */
    public static function str_starts_with($haystack, $needle) {}

    /**
     * Checks if a string ends with another string.
     * @param string $haystack
     * @param string $needle
     * @return bool
     */
    public static function str_ends_with($haystack, $needle) {}

    /**
     * Finds first occurrence of a string.
     * @param string $haystack The string to search in.
     * @param \Pchp\Core\PhpValue $needle The substring to search for.
     * @param bool $beforeNeedle If TRUE, strstr() returns the part of the haystack before the first occurrence of the needle.
     * @return string Part of  string from the first occurrence of  to the end of  or null if  is not found.
     */
    public static function strstr($haystack, $needle, $beforeNeedle = null) {}

    /**
     * Finds first occurrence of a string. Alias of .
     * @param string $haystack
     * @param \Pchp\Core\PhpValue $needle
     * @return string
     */
    public static function strchr($haystack, $needle) {}

    /**
     * Case insensitive version of .
     * @param string $haystack
     * @param \Pchp\Core\PhpValue $needle
     * @param bool $beforeNeedle If TRUE, strstr() returns the part of the haystack before the first occurrence of the needle.
     * @return string
     */
    public static function stristr($haystack, $needle, $beforeNeedle = null) {}

    /**
     * This function returns the portion of haystack  which starts at the last occurrence of needle  and goes until the end of haystack .
     * @param string $haystack The string to search in.
     * @param \Pchp\Core\PhpValue $needle If needle contains more than one character, only the first is used. This behavior is different from that of strstr(). If needle is not a string, it is converted to an integer and applied as the ordinal value of a character.
     * @return string This function returns the portion of string, or FALSE  if needle  is not found.
     */
    public static function strrchr($haystack, $needle) {}

    /**
     * Finds first occurence of any of given characters.
     * @param string $haystack The string to search in.
     * @param string $charList The characters to search for given as a string.
     * @return string Part of  string from the first occurrence of any of characters contained in  to the end of  or null if no character is found.
     */
    public static function strpbrk($haystack, $charList) {}

    /**
     * Returns string with all alphabetic characters converted to lowercase. Note that 'alphabetic' is determined by the current culture.
     * @param string $str The string to convert.
     * @return string The lowercased string or empty string if  is null.
     */
    public static function strtolower($str) {}

    /**
     * Returns string with all alphabetic characters converted to lowercase. Note that 'alphabetic' is determined by the current culture.
     * @param string $str The string to convert.
     * @return string The uppercased string or empty string if  is null.
     */
    public static function strtoupper($str) {}

    /**
     * This function encodes the string data to UTF-8, and returns the encoded version. UTF-8 is a standard mechanism used by Unicode for encoding wide character values into a byte stream. UTF-8 is transparent to plain ASCII characters, is self-synchronized (meaning it is possible for a program to figure out where in the bytestream characters start) and can be used with normal string comparison functions for sorting and such. PHP encodes UTF-8 characters in up to four bytes.
     * @param \Pchp\Core\PhpString $data An ISO-8859-1 string.
     * @return string Returns the UTF-8 translation of data.
     */
    public static function utf8_encode($data) {}

    /**
     * This function decodes data, assumed to be UTF-8 encoded, to ISO-8859-1.
     * @param string $data An ISO-8859-1 string.
     * @return \Pchp\Core\PhpString Returns the UTF-8 translation of data.
     */
    public static function utf8_decode($data) {}

}
