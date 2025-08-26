<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.ArrayUtils
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Utilities manipulating arrays.
 */
abstract class ArrayUtils
{
    /**
     * @var array
     * Empty int array.
     */
    public static $EmptyIntegers;

    /**
     * @var array
     * Empty ushort array.
     */
    public static $EmptyUShorts;

    /**
     * @var array
     * Empty object array.
     */
    public static $EmptyObjects;

    /**
     * @var array
     * Empty byte array.
     */
    public static $EmptyBytes;

    /**
     * @var array
     * Empty  array.
     */
    public static $EmptyStrings;

    /**
     * Converts a  to an array of strings.
     * @param \System\Collections\IList $list The list of strings.
     * @return array The array of strings.
     */
    public static function ToStringArray($list) {}

    /**
     * Searches for specified character in sorted array of characters.
     * @param array $array The array to search in.
     * @param \System\Char $c The character to search for.
     * @return int The position of the  in  or -1 if not found.
     */
    public static function BinarySearch($array, $c) {}

    /**
     * Compare arrays of  reference.
     * @param array $x
     * @param array $y
     * @return bool True if  and  references are equal or single elements matches.
     */
    public static function Equals($x, $y) {}

    /**
     * Concats two arrays of bytes.
     * @param array $x The first array of bytes to be concatenated.
     * @param array $y The second array of bytes to be concatenated.
     * @return array The concatenation of  and .
     */
    public static function Concat($x, $y) {}

    /**
     * Read all the bytes from input stream to byte array.
     * @param \System\IO\Stream $input Input stream.
     * @return array Array of bytes read from the input stream.
     */
    public static function ReadAllBytes($input) {}

}
