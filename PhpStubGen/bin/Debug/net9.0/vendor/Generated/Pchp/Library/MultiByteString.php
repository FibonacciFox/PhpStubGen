<?php
declare(strict_types=1);

namespace Pchp\Library;

/**
 * Stub generated from .NET type Pchp.Library.MultiByteString
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class MultiByteString
{
    /**
     * @method bool mb_internal_encoding(\Pchp\Core\Context $ctx, string $encodingName)
     * @method \Pchp\Core\PhpArray mb_str_split(\Pchp\Core\Context $ctx, \Pchp\Core\PhpString $string, int $split_length, string $encoding)
     * @method int mb_strpos(\Pchp\Core\Context $ctx, \Pchp\Core\PhpValue $haystack, \Pchp\Core\PhpValue $needle, int $offset, string $encoding)
     * @method int mb_stripos(\Pchp\Core\Context $ctx, \Pchp\Core\PhpValue $haystack, \Pchp\Core\PhpValue $needle, int $offset, string $encoding)
     * @method \System\Object mb_substitute_character(\System\Object $substrchar)
     * @method bool mb_language(string $language)
     * @method bool mb_regex_encoding(\Pchp\Core\Context $ctx, string $encodingName)
     * @method bool mb_http_output(\Pchp\Core\Context $ctx, string $encodingName)
     * @method \Pchp\Core\PhpValue mb_detect_order(\Pchp\Core\Context $ctx, \Pchp\Core\PhpValue $encoding_list)
     */
    /**
     * Get encoding used by default in the extension.
     * @param \Pchp\Core\Context $ctx
     * @return string
     */
    public static function mb_internal_encoding($ctx) {}

    /**
     * Get a MIME charset string for a specific encoding.
     * @param string $encoding_name The encoding being checked. Its BodyName or PHP/Phalanger name.
     * @return string The MIME charset string for given character encoding.
     */
    public static function mb_preferred_mime_name($encoding_name) {}

    /**
     * Returns an array of all supported encodings.
     * @return \Pchp\Core\PhpArray
     */
    public static function mb_list_encodings() {}

    /**
     * Alias to .
     * @param string $haystack
     * @param string $needle
     * @param string $encoding
     * @return int
     */
    public static function mb_substr_count($haystack, $needle, $encoding = null) {}

    /**
     * Performs string splitting to an array of chunks of size 1.
     * @param string $string
     * @return \Pchp\Core\PhpArray
     */
    public static function mb_str_split($string) {}

    /**
     * @param \Pchp\Core\Context $ctx
     * @param \Pchp\Core\PhpValue $str
     * @param string $encoding
     * @return string
     */
    public static function mb_strtoupper($ctx, $str, $encoding = null) {}

    /**
     * @param \Pchp\Core\Context $ctx
     * @param \Pchp\Core\PhpValue $str
     * @param string $encoding
     * @return string
     */
    public static function mb_strtolower($ctx, $str, $encoding = null) {}

    /**
     * Counts characters in a Unicode string or multi-byte string in PhpBytes.
     * @param \Pchp\Core\Context $ctx
     * @param \Pchp\Core\PhpString $str
     * @param string $encoding
     * @return int
     */
    public static function mb_strlen($ctx, $str, $encoding = null) {}

    /**
     * Return width of string.
     * @param \Pchp\Core\Context $ctx
     * @param \Pchp\Core\PhpValue $str
     * @param string $encoding
     * @return int
     */
    public static function mb_strwidth($ctx, $str, $encoding = null) {}

    /**
     * @param string $haystack
     * @param string $needle
     * @param int $offset
     * @return int
     */
    public static function mb_strpos($haystack, $needle, $offset = null) {}

    /**
     * @param string $haystack
     * @param string $needle
     * @param int $offset
     * @return int
     */
    public static function mb_stripos($haystack, $needle, $offset = null) {}

    /**
     * @param \Pchp\Core\Context $ctx
     * @param string $encoded_string
     * @return bool
     */
    public static function mb_parse_str($ctx, $encoded_string) {}

    /**
     * Perform case folding on a string.
     * @param string $str
     * @param \Pchp\Library\MultiByteString\CaseConstants $mode
     * @param string $encoding
     * @return string
     */
    public static function mb_convert_case($str, $mode, $encoding = null) {}

    /**
     * Converts the character encoding of  to .
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param \Pchp\Core\PhpString $str Input string.
     * @param string $to_encoding Target encoding.
     * @param \Pchp\Core\PhpValue $from_encoding Encodings to try for decoding . It is either an array, or a comma separated enumerated list. If from_encoding is not specified, the internal encoding will be used.
     * @return \Pchp\Core\PhpString Converted string.
     */
    public static function mb_convert_encoding($ctx, $str, $to_encoding, $from_encoding = null) {}

    /**
     * Convert character code in variables.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param string $to_encoding The encoding that the string is being converted to.
     * @param \Pchp\Core\PhpValue $from_encoding Array or comma separated list of encodings. If NULL, the detect_order is used.
     * @param array $vars Reference to the variable being converted. String, Array and Object are accepted.
     * @return string The character encoding before conversion for success, or FALSE for failure.
     */
    public static function mb_convert_variables($ctx, $to_encoding, $from_encoding, $vars) {}

    /**
     * Check if the string is valid for the specified encoding
     * @param \Pchp\Core\Context $ctx
     * @param \Pchp\Core\PhpString $var
     * @param string $encoding
     * @return bool
     */
    public static function mb_check_encoding($ctx, $var = null, $encoding = null) {}

    /**
     * Replace ill-formed byte sequence with substitute character. Although always returns a valid Unicode string value.
     * @param \Pchp\Core\Context $ctx
     * @param \Pchp\Core\PhpString $str
     * @param string $encoding
     * @return string A string value where any ill-formed sequence is replaced with '?' character.
     */
    public static function mb_scrub($ctx, $str, $encoding = null) {}

    /**
     * @return \System\Object
     */
    public static function mb_substitute_character() {}

    /**
     * @param \Pchp\Core\Context $ctx
     * @param string $str
     * @param int $start
     * @param int $width
     * @param string $trimmarker
     * @param string $encoding
     * @return string
     */
    public static function mb_strimwidth($ctx, $str, $start, $width, $trimmarker = null, $encoding = null) {}

    /**
     * @param \Pchp\Core\Context $ctx
     * @param string $haystack
     * @param string $needle
     * @param bool $part
     * @param string $encoding
     * @return string
     */
    public static function mb_strstr($ctx, $haystack, $needle, $part = null, $encoding = null) {}

    /**
     * @param \Pchp\Core\Context $ctx
     * @param string $haystack
     * @param string $needle
     * @param bool $part
     * @param string $encoding
     * @return string
     */
    public static function mb_stristr($ctx, $haystack, $needle, $part = null, $encoding = null) {}

    /**
     * @param \Pchp\Core\Context $ctx
     * @param string $haystack
     * @param string $needle
     * @param int $offset
     * @param string $encoding
     * @return int
     */
    public static function mb_strrpos($ctx, $haystack, $needle, $offset = null, $encoding = null) {}

    /**
     * @param \Pchp\Core\Context $ctx
     * @param string $haystack
     * @param string $needle
     * @param int $offset
     * @param string $encoding
     * @return int
     */
    public static function mb_strripos($ctx, $haystack, $needle, $offset = null, $encoding = null) {}

    /**
     * @param string $haystack
     * @param string $needle
     * @param bool $part
     * @param string $encoding
     * @return string
     */
    public static function mb_strrchr($haystack, $needle, $part = null, $encoding = null) {}

    /**
     * @param string $haystack
     * @param string $needle
     * @param bool $part
     * @param string $encoding
     * @return string
     */
    public static function mb_strrichr($haystack, $needle, $part = null, $encoding = null) {}

    /**
     * Returns a code point of character or  on failure.
     * @param \Pchp\Core\Context $ctx
     * @param \Pchp\Core\PhpString $str
     * @param string $encoding
     * @return int
     */
    public static function mb_ord($ctx, $str, $encoding = null) {}

    /**
     * Returns a specific character or FALSE on failure.
     * @param int $cp
     * @param string $encoding
     * @return string
     */
    public static function mb_chr($cp, $encoding = null) {}

    /**
     * Get language used by mail functions.
     * @return string
     */
    public static function mb_language() {}

    /**
     * @param \Pchp\Core\Context $ctx
     * @param string $to
     * @param string $subject
     * @param string $message
     * @param string $additional_headers
     * @param string $additional_parameter
     * @return bool
     */
    public static function mb_send_mail($ctx, $to, $subject, $message, $additional_headers = null, $additional_parameter = null) {}

    /**
     * Get encoding used by regex in the extension.
     * @param \Pchp\Core\Context $ctx
     * @return string
     */
    public static function mb_regex_encoding($ctx) {}

    /**
     * Returns the internal setting parameters of mbstring.
     * @param \Pchp\Core\Context $ctx
     * @param string $type
     * @return \Pchp\Core\PhpValue
     */
    public static function mb_get_info($ctx, $type = null) {}

    /**
     * Detects the HTTP input character encoding.
     * @param string $type Input string specifies the input type. "G" for GET, "P" for POST, "C" for COOKIE, "S" for string, "L" for list, and "I" for the whole list (will return array). If type is omitted, it returns the last input type processed.
     * @return bool The character encoding name, as per the type. If mb_http_input() does not process specified HTTP input, it returns FALSE.
     */
    public static function mb_http_input($type = null) {}

    /**
     * @param \Pchp\Core\Context $ctx
     * @return string
     */
    public static function mb_http_output($ctx) {}

    /**
     * Get character encoding detection order.
     * @param \Pchp\Core\Context $ctx
     * @return \Pchp\Core\PhpArray An ordered array of the encodings is returned.
     */
    public static function mb_detect_order($ctx) {}

    /**
     * Detects character encoding in string str.
     * @param \Pchp\Core\Context $ctx
     * @param \Pchp\Core\PhpString $str The string being detected.
     * @param \Pchp\Core\PhpValue $encoding_list A list of character encoding. Encoding order may be specified by array or comma separated list string.If omitted, detect_order is used.
     * @param bool $strict strict specifies whether to use the strict encoding detection or not. Default is FALSE.
     * @return string The detected character encoding or FALSE if the encoding cannot be detected from the given string.
     */
    public static function mb_detect_encoding($ctx, $str, $encoding_list = null, $strict = null) {}

}
