<?php
declare(strict_types=1);

namespace ComponentAce\Compression\Libs\zlib;

/**
 * Stub generated from .NET type ComponentAce.Compression.Libs.zlib.SupportClass
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class SupportClass
{
    /**
     * @method int Identity(int $literal)
     * @method float Identity(float $literal)
     * @method float Identity(float $literal)
     * @method int URShift(int $number, int $bits)
     * @method int URShift(int $number, int $bits)
     * @method int URShift(int $number, int $bits)
     * @method int ReadInput(\System\IO\TextReader $sourceTextReader, array $target, int $start, int $count)
     */
    /**
     * This method returns the literal value received
     * @param int $literal The literal to return
     * @return int The received value
     */
    public static function Identity($literal) {}

    /**
     * Performs an unsigned bitwise right shift with the specified number
     * @param int $number Number to operate on
     * @param int $bits Ammount of bits to shift
     * @return int The resulting number from the shift operation
     */
    public static function URShift($number, $bits) {}

    /**
     * Reads a number of characters from the current source Stream and writes the data to the target array at the specified index.
     * @param \System\IO\Stream $sourceStream The source Stream to read from.
     * @param array $target Contains the array of characteres read from the source Stream.
     * @param int $start The starting index of the target array.
     * @param int $count The maximum number of characters to read from the source Stream.
     * @return int The number of characters read. The number will be less than or equal to count depending on the data available in the source Stream. Returns -1 if the end of the stream is reached.
     */
    public static function ReadInput($sourceStream, $target, $start, $count) {}

    /**
     * Converts a string to an array of bytes
     * @param string $sourceString The string to be converted
     * @return array The new array of bytes
     */
    public static function ToByteArray($sourceString) {}

    /**
     * Converts an array of bytes to an array of chars
     * @param array $byteArray The array of bytes to convert
     * @return array The new array of chars
     */
    public static function ToCharArray($byteArray) {}

}
