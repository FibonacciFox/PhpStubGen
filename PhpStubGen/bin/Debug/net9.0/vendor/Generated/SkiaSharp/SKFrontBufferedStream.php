<?php
declare(strict_types=1);

namespace SkiaSharp;

/**
 * Stub generated from .NET type SkiaSharp.SKFrontBufferedStream
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A read-only stream that buffers the specified first chunk of bytes.
 */
class SKFrontBufferedStream extends \System\IO\Stream
{
    /**
     * @var bool
     * Gets a value indicating whether the current stream supports reading.
     */
    public $CanRead;

    /**
     * @var bool
     * Gets a value indicating whether the current stream supports seeking.
     */
    public $CanSeek;

    /**
     * @var bool
     * Gets a value indicating whether the current stream supports writing.
     */
    public $CanWrite;

    /**
     * @var int
     * Gets the stream length in bytes.
     */
    public $Length;

    /**
     * @var int
     * Gets the position within the current stream.
     */
    public $Position;

    /**
     * Clears all buffers for this stream and causes any buffered data to be written to the underlying device.
     * @return void
     */
    public function Flush() {}

    /**
     * Copies bytes from the current buffered stream to an array.
     * @param array $buffer The buffer to which bytes are to be copied.
     * @param int $offset The byte offset in the buffer at which to begin reading bytes.
     * @param int $count The number of bytes to be read.
     * @return int Returns the total number of bytes read into the buffer array.
     */
    public function Read($buffer, $offset, $count) {}

    /**
     * Sets the position within the current buffered stream.
     * @param int $offset The byte offset relative to the specified origin.
     * @param \System\IO\SeekOrigin $origin The reference point from which to obtain the new position.
     * @return int Returns the new position within the current buffered stream.
     */
    public function Seek($offset, $origin) {}

    /**
     * Sets the length of the buffered stream.
     * @param int $value An integer indicating the desired length of the current buffered stream in bytes.
     * @return void
     */
    public function SetLength($value) {}

    /**
     * Copies bytes to the buffered stream and advances the current position within the buffered stream by the number of bytes written.
     * @param array $buffer The byte array from which to copy count bytes to the current buffered stream.
     * @param int $offset The offset in the buffer at which to begin copying bytes to the current buffered stream.
     * @param int $count The number of bytes to be written to the current buffered stream.
     * @return void
     */
    public function Write($buffer, $offset, $count) {}

}
