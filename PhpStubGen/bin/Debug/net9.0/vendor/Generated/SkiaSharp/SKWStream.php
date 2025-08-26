<?php
declare(strict_types=1);

namespace SkiaSharp;

/**
 * Stub generated from .NET type SkiaSharp.SKWStream
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * An abstraction for writing a stream of bytes, which can be backed by memory, or a file, or something else.
 */
abstract class SKWStream extends \SkiaSharp\SKObject
{
    /**
     * @var int
     * Gets the number of bytes written so far.
     */
    public $BytesWritten;

    /**
     * Write the provided data to the stream.
     * @param array $buffer The data buffer to write.
     * @param int $size The number of bytes from the buffer to write.
     * @return bool Returns true if the write succeeded, otherwise false.
     */
    public function Write($buffer, $size) {}

    /**
     * Write a newline character to the stream, if one was not already written.
     * @return bool Returns true if the write succeeded, otherwise false.
     */
    public function NewLine() {}

    /**
     * Flush the buffer to the underlying destination.
     * @return void
     */
    public function Flush() {}

    /**
     * Write a single byte to the stream.
     * @param int $value The byte to write.
     * @return bool Returns true if the write succeeded, otherwise false.
     */
    public function Write8($value) {}

    /**
     * Write a single, unsigned 16-bit integer to the stream.
     * @param int $value The unsigned 16-bit integer to write.
     * @return bool Returns true if the write succeeded, otherwise false.
     */
    public function Write16($value) {}

    /**
     * Write a single, unsigned 32-bit integer to the stream.
     * @param int $value The unsigned 32-bit integer to write.
     * @return bool Returns true if the write succeeded, otherwise false.
     */
    public function Write32($value) {}

    /**
     * Write a string to the stream as a string.
     * @param string $value The string to write.
     * @return bool Returns true if the write succeeded, otherwise false.
     */
    public function WriteText($value) {}

    /**
     * Write a 32-bit integer to the stream as a string.
     * @param int $value The 32-bit integer to write.
     * @return bool Returns true if the write succeeded, otherwise false.
     */
    public function WriteDecimalAsTest($value) {}

    /**
     * Write a single 64-bit integer to the stream as a string.
     * @param int $value The 64-bit integer to write.
     * @param int $digits The number of digits (length) to use when writing.
     * @return bool Returns true if the write succeeded, otherwise false.
     */
    public function WriteBigDecimalAsText($value, $digits) {}

    /**
     * Write an unsigned, 32-bit integer to the stream as a hexadecimal string.
     * @param int $value The unsigned, 32-bit integer to write.
     * @param int $digits The number of digits (length) to use when writing.
     * @return bool Returns true if the write succeeded, otherwise false.
     */
    public function WriteHexAsText($value, $digits) {}

    /**
     * Write a single, floating-point number to the stream as text.
     * @param float $value The floating-point number to write.
     * @return bool Returns true if the write succeeded, otherwise false.
     */
    public function WriteScalarAsText($value) {}

    /**
     * Write a single boolean to the stream.
     * @param bool $value The boolean to write.
     * @return bool Returns true if the write succeeded, otherwise false.
     */
    public function WriteBool($value) {}

    /**
     * Write a single, floating-point number to the stream.
     * @param float $value The floating-point number to write.
     * @return bool Returns true if the write succeeded, otherwise false.
     */
    public function WriteScalar($value) {}

    /**
     * Write a single, unsigned 32-bit integer to the stream in the smallest space possible.
     * @param int $value The unsigned 32-bit integer to write.
     * @return bool Returns true if the write succeeded, otherwise false.
     */
    public function WritePackedUInt32($value) {}

    /**
     * Write the contents of the specified stream to this stream.
     * @param \SkiaSharp\SKStream $input The stream to write.
     * @param int $length The number of bytes to write.
     * @return bool Returns true if the write succeeded, otherwise false.
     */
    public function WriteStream($input, $length) {}

    /**
     * Returns the number of bytes in the stream required to store the specified value.
     * @param int $value The value to store.
     * @return int Returns the number of bytes required.
     */
    public static function GetSizeOfPackedUInt32($value) {}

}
