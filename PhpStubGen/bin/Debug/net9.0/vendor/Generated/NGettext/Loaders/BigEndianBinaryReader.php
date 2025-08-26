<?php
declare(strict_types=1);

namespace NGettext\Loaders;

/**
 * Stub generated from .NET type NGettext.Loaders.BigEndianBinaryReader
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Reads primitive data types as binary values represented in big endian byte order.
 */
class BigEndianBinaryReader extends \System\IO\BinaryReader
{
    /**
     * Reads a 2-byte signed integer from the current stream and advances the current position of the stream by two bytes.
     * @return int A 2-byte signed integer read from the current stream.
     */
    public function ReadInt16() {}

    /**
     * Reads a 2-byte unsigned integer from the current stream using little-endian encoding and advances the position of the stream by two bytes.
     * @return int A 2-byte unsigned integer read from this stream.
     */
    public function ReadUInt16() {}

    /**
     * Reads a 4-byte signed integer from the current stream and advances the current position of the stream by four bytes.
     * @return int A 4-byte signed integer read from the current stream.
     */
    public function ReadInt32() {}

    /**
     * Reads a 4-byte unsigned integer from the current stream and advances the position of the stream by four bytes.
     * @return int A 4-byte unsigned integer read from this stream.
     */
    public function ReadUInt32() {}

    /**
     * Reads an 8-byte signed integer from the current stream and advances the current position of the stream by eight bytes.
     * @return int An 8-byte signed integer read from the current stream.
     */
    public function ReadInt64() {}

    /**
     * Reads an 8-byte unsigned integer from the current stream and advances the position of the stream by eight bytes.
     * @return int An 8-byte unsigned integer read from this stream.
     */
    public function ReadUInt64() {}

    /**
     * Reads a 4-byte floating point value from the current stream and advances the current position of the stream by four bytes.
     * @return float A 4-byte floating point value read from the current stream.
     */
    public function ReadSingle() {}

    /**
     * Reads an 8-byte floating point value from the current stream and advances the current position of the stream by eight bytes.
     * @return float An 8-byte floating point value read from the current stream.
     */
    public function ReadDouble() {}

}
