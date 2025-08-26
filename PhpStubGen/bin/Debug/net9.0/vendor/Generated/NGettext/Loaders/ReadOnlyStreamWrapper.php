<?php
declare(strict_types=1);

namespace NGettext\Loaders;

/**
 * Stub generated from .NET type NGettext.Loaders.ReadOnlyStreamWrapper
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Stream wrapper that prevents closing and writing to underlying stream.
 */
class ReadOnlyStreamWrapper extends \System\IO\Stream
{
    /**
     * @var \System\IO\Stream
     * Gets or sets the underlying stream.
     */
    public $BaseStream;

    /**
     * @var bool
     * When overridden in a derived class, gets a value indicating whether the current stream supports reading.
     */
    public $CanRead;

    /**
     * @var bool
     * When overridden in a derived class, gets a value indicating whether the current stream supports seeking.
     */
    public $CanSeek;

    /**
     * @var bool
     * When overridden in a derived class, gets a value indicating whether the current stream supports writing.
     */
    public $CanWrite;

    /**
     * @var int
     * When overridden in a derived class, gets the length in bytes of the stream.
     */
    public $Length;

    /**
     * @var int
     * When overridden in a derived class, gets or sets the position within the current stream.
     */
    public $Position;

    /**
     * When overridden in a derived class, clears all buffers for this stream and causes any buffered data to be written to the underlying device.
     * @return void
     */
    public function Flush() {}

    /**
     * When overridden in a derived class, sets the position within the current stream.
     * @param int $offset A byte offset relative to the  parameter.
     * @param \System\IO\SeekOrigin $origin A value of type  indicating the reference point used to obtain the new position.
     * @return int The new position within the current stream.
     */
    public function Seek($offset, $origin) {}

    /**
     * When overridden in a derived class, sets the length of the current stream.
     * @param int $value The desired length of the current stream in bytes.
     * @return void
     */
    public function SetLength($value) {}

    /**
     * When overridden in a derived class, reads a sequence of bytes from the current stream and advances the position within the stream by the number of bytes read.
     * @param array $buffer An array of bytes. When this method returns, the buffer contains the specified byte array with the values between  and ( +  - 1) replaced by the bytes read from the current source.
     * @param int $offset The zero-based byte offset in  at which to begin storing the data read from the current stream.
     * @param int $count The maximum number of bytes to be read from the current stream.
     * @return int The total number of bytes read into the buffer. This can be less than the number of bytes requested if that many bytes are not currently available, or zero (0) if the end of the stream has been reached.
     */
    public function Read($buffer, $offset, $count) {}

    /**
     * When overridden in a derived class, writes a sequence of bytes to the current stream and advances the current position within this stream by the number of bytes written.
     * @param array $buffer An array of bytes. This method copies  bytes from  to the current stream.
     * @param int $offset The zero-based byte offset in  at which to begin copying bytes to the current stream.
     * @param int $count The number of bytes to be written to the current stream.
     * @return void
     */
    public function Write($buffer, $offset, $count) {}

    /**
     * Begins an asynchronous read operation.
     * @param array $buffer The buffer to read the data into.
     * @param int $offset The byte offset in  at which to begin writing data read from the stream.
     * @param int $count The maximum number of bytes to read.
     * @param \System\AsyncCallback $callback An optional asynchronous callback, to be called when the read is complete.
     * @param \System\Object $state A user-provided object that distinguishes this particular asynchronous read request from other requests.
     * @return \System\IAsyncResult An  that represents the asynchronous read, which could still be pending.
     */
    public function BeginRead($buffer, $offset, $count, $callback, $state) {}

    /**
     * Begins an asynchronous write operation.
     * @param array $buffer The buffer to write data from.
     * @param int $offset The byte offset in  from which to begin writing.
     * @param int $count The maximum number of bytes to write.
     * @param \System\AsyncCallback $callback An optional asynchronous callback, to be called when the write is complete.
     * @param \System\Object $state A user-provided object that distinguishes this particular asynchronous write request from other requests.
     * @return \System\IAsyncResult An IAsyncResult that represents the asynchronous write, which could still be pending.
     */
    public function BeginWrite($buffer, $offset, $count, $callback, $state) {}

    /**
     * Waits for the pending asynchronous read to complete.
     * @param \System\IAsyncResult $asyncResult The reference to the pending asynchronous request to finish.
     * @return int The number of bytes read from the stream, between zero (0) and the number of bytes you requested. Streams return zero (0) only at the end of the stream, otherwise, they should block until at least one byte is available.
     */
    public function EndRead($asyncResult) {}

    /**
     * Ends an asynchronous write operation.
     * @param \System\IAsyncResult $asyncResult A reference to the outstanding asynchronous I/O request.
     * @return void
     */
    public function EndWrite($asyncResult) {}

    /**
     * Reads a byte from the stream and advances the position within the stream by one byte, or returns -1 if at the end of the stream.
     * @return int The unsigned byte cast to an Int32, or -1 if at the end of the stream.
     */
    public function ReadByte() {}

    /**
     * Writes a byte to the current position in the stream and advances the position within the stream by one byte.
     * @param int $value The byte to write to the stream.
     * @return void
     */
    public function WriteByte($value) {}

    /**
     * Closes the current stream and releases any resources (such as sockets and file handles) associated with the current stream.
     * @return void
     */
    public function Close() {}

}
