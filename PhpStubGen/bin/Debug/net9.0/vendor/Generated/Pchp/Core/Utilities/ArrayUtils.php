<?php
declare(strict_types=1);

namespace Pchp\Core\Utilities;

/**
 * Stub generated from .NET type Pchp.Core.Utilities.ArrayUtils
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class ArrayUtils
{
    /**
     * @var array
     */
    public static $EmptyValues;

    /**
     * @var array
     */
    public static $EmptyObjects;

    /**
     * @var array
     */
    public static $EmptyBytes;

    /**
     * @var array
     */
    public static $EmptyStrings;

    /**
     * Writes a sequence of bytes to the current stream and advances the current position within this stream by the number of bytes written.
     * @param \System\IO\Stream $stream
     * @param array $bytes
     * @return void
     */
    public static function Write($stream, $bytes) {}

    /**
     * Writes a sequence of bytes to the current stream and advances the current position within this stream by the number of bytes written.
     * @param \System\IO\Stream $stream
     * @param array $bytes
     * @return \System\Threading\Tasks\Task
     */
    public static function WriteAsync($stream, $bytes) {}

    /**
     * Decodes a sequence of bytes from the specified byte array into a string.
     * @param \System\Text\Encoding $encoding
     * @param array $bytes
     * @return string
     */
    public static function GetString($encoding, $bytes) {}

    /**
     * Gets last character of the string.
     * @param string $str
     * @return \System\Char Last character or \0.
     */
    public static function Last($str) {}

    /**
     * Fills a portion of an array of bytes by specified byte.
     * @param array $array The array to fill.
     * @param int $value The value to fill the array with.
     * @param int $offset The index of the first byte to be set.
     * @param int $count The number of bytes to be set.
     * @return void
     */
    public static function Fill($array, $value, $offset, $count) {}

    /**
     * Searches for specified character in sorted array of characters. Specialized version of .
     * @param array $array The array to search in.
     * @param \System\Char $c The character to search for.
     * @return int The position of the  in  or -1 if not found.
     */
    public static function BinarySearch($array, $c) {}

}
