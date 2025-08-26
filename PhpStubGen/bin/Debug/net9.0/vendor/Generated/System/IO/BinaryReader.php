<?php
declare(strict_types=1);

namespace System\IO;

/**
 * Stub generated from .NET type System.IO.BinaryReader
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class BinaryReader implements \System\IDisposable
{
    /**
     * @var \System\IO\Stream
     */
    public $BaseStream;

    /**
     * @method int Read(array $buffer, int $index, int $count)
     * @method int Read(array $buffer, int $index, int $count)
     */
    /**
     * @return void
     */
    public function Dispose() {}

    /**
     * @return void
     */
    public function Close() {}

    /**
     * @return int
     */
    public function PeekChar() {}

    /**
     * @return int
     */
    public function Read() {}

    /**
     * @return int
     */
    public function ReadByte() {}

    /**
     * @return int
     */
    public function ReadSByte() {}

    /**
     * @return bool
     */
    public function ReadBoolean() {}

    /**
     * @return \System\Char
     */
    public function ReadChar() {}

    /**
     * @return int
     */
    public function ReadInt16() {}

    /**
     * @return int
     */
    public function ReadUInt16() {}

    /**
     * @return int
     */
    public function ReadInt32() {}

    /**
     * @return int
     */
    public function ReadUInt32() {}

    /**
     * @return int
     */
    public function ReadInt64() {}

    /**
     * @return int
     */
    public function ReadUInt64() {}

    /**
     * @return \System\Half
     */
    public function ReadHalf() {}

    /**
     * @return float
     */
    public function ReadSingle() {}

    /**
     * @return float
     */
    public function ReadDouble() {}

    /**
     * @return float
     */
    public function ReadDecimal() {}

    /**
     * @return string
     */
    public function ReadString() {}

    /**
     * @param int $count
     * @return array
     */
    public function ReadChars($count) {}

    /**
     * @param int $count
     * @return array
     */
    public function ReadBytes($count) {}

    /**
     * @return int
     */
    public function Read7BitEncodedInt() {}

    /**
     * @return int
     */
    public function Read7BitEncodedInt64() {}

}
