<?php
declare(strict_types=1);

namespace System\Reflection\Metadata;

/**
 * Stub generated from .NET type System.Reflection.Metadata.BlobReader
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class BlobReader extends \System\ValueType
{
    /**
     * @var int
     */
    public $Length;

    /**
     * @var int
     */
    public $Offset;

    /**
     * @var int
     */
    public $RemainingBytes;

    /**
     * @method void ReadBytes(int $byteCount, array $buffer, int $bufferOffset)
     */
    /**
     * @return void
     */
    public function Reset() {}

    /**
     * @param int $alignment
     * @return void
     */
    public function Align($alignment) {}

    /**
     * @return bool
     */
    public function ReadBoolean() {}

    /**
     * @return int
     */
    public function ReadSByte() {}

    /**
     * @return int
     */
    public function ReadByte() {}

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
     * @return float
     */
    public function ReadSingle() {}

    /**
     * @return float
     */
    public function ReadDouble() {}

    /**
     * @return \System\Guid
     */
    public function ReadGuid() {}

    /**
     * @return float
     */
    public function ReadDecimal() {}

    /**
     * @return \System\DateTime
     */
    public function ReadDateTime() {}

    /**
     * @return \System\Reflection\Metadata\SignatureHeader
     */
    public function ReadSignatureHeader() {}

    /**
     * @param int $value
     * @return int
     */
    public function IndexOf($value) {}

    /**
     * @param int $byteCount
     * @return string
     */
    public function ReadUTF8($byteCount) {}

    /**
     * @param int $byteCount
     * @return string
     */
    public function ReadUTF16($byteCount) {}

    /**
     * @param int $byteCount
     * @return array
     */
    public function ReadBytes($byteCount) {}

    /**
     * @return int
     */
    public function ReadCompressedInteger() {}

    /**
     * @return int
     */
    public function ReadCompressedSignedInteger() {}

    /**
     * @return \System\Reflection\Metadata\SerializationTypeCode
     */
    public function ReadSerializationTypeCode() {}

    /**
     * @return \System\Reflection\Metadata\SignatureTypeCode
     */
    public function ReadSignatureTypeCode() {}

    /**
     * @return string
     */
    public function ReadSerializedString() {}

    /**
     * @return \System\Reflection\Metadata\EntityHandle
     */
    public function ReadTypeHandle() {}

    /**
     * @return \System\Reflection\Metadata\BlobHandle
     */
    public function ReadBlobHandle() {}

    /**
     * @param \System\Reflection\Metadata\ConstantTypeCode $typeCode
     * @return \System\Object
     */
    public function ReadConstant($typeCode) {}

}
