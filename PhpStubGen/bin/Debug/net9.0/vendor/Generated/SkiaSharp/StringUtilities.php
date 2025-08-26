<?php
declare(strict_types=1);

namespace SkiaSharp;

/**
 * Stub generated from .NET type SkiaSharp.StringUtilities
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Various utility methods for when working with strings and text.
 */
abstract class StringUtilities
{
    /**
     * @method array GetEncodedText(string $text, \SkiaSharp\SKTextEncoding $encoding)
     * @method string GetString(\System\IntPtr $data, int $dataLength, \SkiaSharp\SKTextEncoding $encoding)
     * @method string GetString(array $data, int $index, int $count, \SkiaSharp\SKTextEncoding $encoding)
     */
    /**
     * Returns the Unicode character code for the specified character.
     * @param string $character The character to get the Unicode character code.
     * @param \SkiaSharp\SKTextEncoding $encoding The encoding of the string.
     * @return int Returns the Unicode character code.
     */
    public static function GetUnicodeCharacterCode($character, $encoding) {}

    /**
     * Encodes the specified string using the encoding as a byte array.
     * @param string $text The text to encode.
     * @param \SkiaSharp\SKEncoding $encoding The encoding to use.
     * @return array Returns the encoded text as a byte array.
     */
    public static function GetEncodedText($text, $encoding) {}

    /**
     * Decodes the specified bytes as a string.
     * @param array $data The bytes representing text.
     * @param \SkiaSharp\SKTextEncoding $encoding The encoding to use.
     * @return string Returns the decoded text.
     */
    public static function GetString($data, $encoding) {}

}
