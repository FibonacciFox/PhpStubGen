<?php
declare(strict_types=1);

namespace Pchp\Library;

/**
 * Stub generated from .NET type Pchp.Library.PhpIconv
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class PhpIconv
{
    /**
     * Retrieve internal configuration variables of iconv extension.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param string $type The value of the optional type can be: - all - input_encoding - output_encoding - internal_encoding
     * @return \Pchp\Core\PhpValue Returns the current value of the internal configuration variable if successful or false on failure. If  is omitted or set to all, iconv_get_encoding() returns an array that stores all these variables.
     */
    public static function iconv_get_encoding($ctx, $type = null) {}

    /**
     * Set current setting for character encoding conversion.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param string $type The value of type can be any one of these: - input_encoding - output_encoding - internal_encoding
     * @param string $charset The character set.
     * @return bool Returns TRUE on success or FALSE on failure.
     */
    public static function iconv_set_encoding($ctx, $type, $charset) {}

    /**
     * Returns the character count of string.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param \Pchp\Core\PhpString $str The string.
     * @param string $charset If charset parameter is omitted,  is assumed to be encoded in iconv.internal_encoding.
     * @return int Returns the character count of str, as an integer.
     */
    public static function iconv_strlen($ctx, $str, $charset = null) {}

    /**
     * Finds position of first occurrence of a needle within a haystack. In contrast to strpos(), the return value of iconv_strpos() is the number of characters that appear before the needle, rather than the offset in bytes to the position where the needle has been found. The characters are counted on the basis of the specified character set charset.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param \Pchp\Core\PhpString $haystack The entire string.
     * @param \Pchp\Core\PhpString $needle The searched substring.
     * @param int $offset The optional offset parameter specifies the position from which the search should be performed.
     * @param string $charset If charset parameter is omitted, string are assumed to be encoded in iconv.internal_encoding.
     * @return int Returns the numeric position of the first occurrence of needle in haystack. If needle is not found, iconv_strpos() will return FALSE.
     */
    public static function iconv_strpos($ctx, $haystack, $needle, $offset = null, $charset = null) {}

    /**
     * Finds the last occurrence of a needle within a haystack. In contrast to strrpos(), the return value of iconv_strrpos() is the number of characters that appear before the needle, rather than the offset in bytes to the position where the needle has been found. The characters are counted on the basis of the specified character set charset.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param \Pchp\Core\PhpString $haystack The entire string.
     * @param \Pchp\Core\PhpString $needle The searched substring.
     * @param string $charset If charset parameter is omitted, string are assumed to be encoded in iconv.internal_encoding.
     * @return int Returns the numeric position of the last occurrence of needle in haystack. If needle is not found, iconv_strpos() will return FALSE.
     */
    public static function iconv_strrpos($ctx, $haystack, $needle, $charset = null) {}

    /**
     * Cuts a portion of  specified by the  and  parameters.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param \Pchp\Core\PhpString $str The original string.
     * @param int $offset If offset is non-negative, iconv_substr() cuts the portion out of str beginning at offset'th character, counting from zero. If offset is negative, iconv_substr() cuts out the portion beginning at the position, offset characters away from the end of str.
     * @param int $length If length is given and is positive, the return value will contain at most length characters of the portion that begins at offset (depending on the length of string). If negative length is passed, iconv_substr() cuts the portion out of str from the offset'th character up to the character that is length characters away from the end of the string. In case offset is also negative, the start position is calculated beforehand according to the rule explained above.
     * @param string $charset If charset parameter is omitted, string are assumed to be encoded in iconv.internal_encoding. Note that offset and length parameters are always deemed to represent offsets that are calculated on the basis of the character set determined by charset, whilst the counterpart substr() always takes these for byte offsets.
     * @return string Returns the portion of str specified by the offset and length parameters. If str is shorter than offset characters long, FALSE will be returned.
     */
    public static function iconv_substr($ctx, $str, $offset, $length = null, $charset = null) {}

    /**
     * Performs a character set conversion on the string str from in_charset to out_charset.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param string $in_charset The input charset.
     * @param string $out_charset The output charset.  If you append the string //TRANSLIT to out_charset transliteration is activated. This means that when a character can't be represented in the target charset, it can be approximated through one or several similarly looking characters.  If you append the string //IGNORE, characters that cannot be represented in the target charset are silently discarded. Otherwise,  is cut from the first illegal character and an E_NOTICE is generated.
     * @param \Pchp\Core\PhpString $str
     * @return \Pchp\Core\PhpString
     */
    public static function iconv($ctx, $in_charset, $out_charset, $str) {}

    /**
     * Decodes a MIME header field.
     * @param string $encoded_string
     * @param int $mode
     * @param string $charset
     * @return string
     */
    public static function iconv_mime_decode($encoded_string, $mode = null, $charset = null) {}

    /**
     * Decodes multiple MIME header fields at once.
     * @param string $headers
     * @param int $mode
     * @param string $charset
     * @return \Pchp\Core\PhpArray
     */
    public static function iconv_mime_decode_headers($headers, $mode = null, $charset = null) {}

    /**
     * Composes a MIME header field.
     * @param string $field_name
     * @param string $field_value
     * @param \Pchp\Core\PhpArray $preference
     * @return string
     */
    public static function iconv_mime_encode($field_name, $field_value, $preference = null) {}

}
