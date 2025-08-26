<?php
declare(strict_types=1);

namespace SkiaSharp;

/**
 * Stub generated from .NET type SkiaSharp.SKStream
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * An abstraction for a source of bytes, which can be backed by memory, or a file, or something else.
 */
abstract class SKStream extends \SkiaSharp\SKObject
{
    /**
     * @var bool
     * Gets a value indicating whether all the bytes in the stream have been read.
     */
    public $IsAtEnd;

    /**
     * @var bool
     * Gets a value indicating whether this stream can report it's current position.
     */
    public $HasPosition;

    /**
     * @var int
     * Gets the current position in the stream. If this is not supported, the position will be reported as 0.
     */
    public $Position;

    /**
     * @var bool
     * Gets a value indicating whether this stream can report it's total length.
     */
    public $HasLength;

    /**
     * @var int
     * Gets the total length of the stream. If this is not supported, the length will be reported as 0.
     */
    public $Length;

    /**
     * @method int Read(\System\IntPtr $buffer, int $size)
     * @method bool Move(int $offset)
     */
    /**
     * Read a single, signed byte.
     * @return int Returns the signed byte that was read.
     */
    public function ReadSByte() {}

    /**
     * Read a single 16-bit integer.
     * @return int Returns the 16-bit integer that was read.
     */
    public function ReadInt16() {}

    /**
     * Read a single 32-bit integer.
     * @return int Returns the 32-bit integer that was read.
     */
    public function ReadInt32() {}

    /**
     * Read a single byte.
     * @return int Returns the byte that was read.
     */
    public function ReadByte() {}

    /**
     * Read a single, unsigned 16-bit integer.
     * @return int Returns the unsigned 16-bit integer that was read.
     */
    public function ReadUInt16() {}

    /**
     * Read a single, unsigned 32-bit integer.
     * @return int Returns the unsigned 32-bit integer that was read.
     */
    public function ReadUInt32() {}

    /**
     * Read a single boolean.
     * @return bool Returns the boolean that was read.
     */
    public function ReadBool() {}

    /**
     * Reads a copy of the specified number of bytes into the provided buffer.
     * @param array $buffer The buffer to read into.
     * @param int $size The number of bytes to read.
     * @return int Returns the number of bytes actually read.
     */
    public function Read($buffer, $size) {}

    /**
     * Attempt to peek at  bytes.
     * @param \System\IntPtr $buffer The buffer to read into.
     * @param int $size The number of bytes to read.
     * @return int Returns the number of bytes actually peeked/copied.
     */
    public function Peek($buffer, $size) {}

    /**
     * Moves the current position on by the specified number of bytes.
     * @param int $size The number of bytes to skip.
     * @return int Returns the actual number bytes that could be skipped.
     */
    public function Skip($size) {}

    /**
     * Rewinds to the beginning of the stream.
     * @return bool Returns true if the stream is known to be at the beginning after this call returns.
     */
    public function Rewind() {}

    /**
     * Seeks to an absolute position in the stream.
     * @param int $position The absolute position.
     * @return bool Returns true if seeking is supported and the seek was successful, otherwise false.
     */
    public function Seek($position) {}

    /**
     * Seeks to an relative offset in the stream.
     * @param int $offset The relative offset.
     * @return bool Returns true if seeking is supported and the seek was successful, otherwise false.
     */
    public function Move($offset) {}

    /**
     * Returns the memory address of the data if the stream is a memory stream.
     * @return \System\IntPtr Returns the memory address of the data, or IntPtr.Zero if the stream is not a memory stream.
     */
    public function GetMemoryBase() {}

}
