<?php
declare(strict_types=1);

namespace System\Reflection\Metadata;

/**
 * Stub generated from .NET type System.Reflection.Metadata.BlobBuilder
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class BlobBuilder
{
    /**
     * @var int
     */
    public $Count;

    /**
     * @method array ToArray(int $start, int $byteCount)
     * @method void WriteContentTo(\System\Reflection\Metadata\BlobBuilder $destination)
     * @method void WriteBytes(int $value, int $byteCount)
     * @method void WriteBytes(array $buffer, int $start, int $byteCount)
     * @method void WriteUTF16(string $value)
     */
    /**
     * @return void
     */
    public function Clear() {}

    /**
     * @return \System\Reflection\Metadata\BlobBuilder\Blobs
     */
    public function GetBlobs() {}

    /**
     * @param \System\Reflection\Metadata\BlobBuilder $other
     * @return bool
     */
    public function ContentEquals($other) {}

    /**
     * @return array
     */
    public function ToArray() {}

    /**
     * @param \System\IO\Stream $destination
     * @return void
     */
    public function WriteContentTo($destination) {}

    /**
     * @param \System\Reflection\Metadata\BlobBuilder $prefix
     * @return void
     */
    public function LinkPrefix($prefix) {}

    /**
     * @param \System\Reflection\Metadata\BlobBuilder $suffix
     * @return void
     */
    public function LinkSuffix($suffix) {}

    /**
     * @param int $byteCount
     * @return \System\Reflection\Metadata\Blob
     */
    public function ReserveBytes($byteCount) {}

    /**
     * @param array $buffer
     * @return void
     */
    public function WriteBytes($buffer) {}

    /**
     * @param \System\IO\Stream $source
     * @param int $byteCount
     * @return int
     */
    public function TryWriteBytes($source, $byteCount) {}

    /**
     * @param int $position
     * @return void
     */
    public function PadTo($position) {}

    /**
     * @param int $alignment
     * @return void
     */
    public function Align($alignment) {}

    /**
     * @param bool $value
     * @return void
     */
    public function WriteBoolean($value) {}

    /**
     * @param int $value
     * @return void
     */
    public function WriteByte($value) {}

    /**
     * @param int $value
     * @return void
     */
    public function WriteSByte($value) {}

    /**
     * @param float $value
     * @return void
     */
    public function WriteDouble($value) {}

    /**
     * @param float $value
     * @return void
     */
    public function WriteSingle($value) {}

    /**
     * @param int $value
     * @return void
     */
    public function WriteInt16($value) {}

    /**
     * @param int $value
     * @return void
     */
    public function WriteUInt16($value) {}

    /**
     * @param int $value
     * @return void
     */
    public function WriteInt16BE($value) {}

    /**
     * @param int $value
     * @return void
     */
    public function WriteUInt16BE($value) {}

    /**
     * @param int $value
     * @return void
     */
    public function WriteInt32BE($value) {}

    /**
     * @param int $value
     * @return void
     */
    public function WriteUInt32BE($value) {}

    /**
     * @param int $value
     * @return void
     */
    public function WriteInt32($value) {}

    /**
     * @param int $value
     * @return void
     */
    public function WriteUInt32($value) {}

    /**
     * @param int $value
     * @return void
     */
    public function WriteInt64($value) {}

    /**
     * @param int $value
     * @return void
     */
    public function WriteUInt64($value) {}

    /**
     * @param float $value
     * @return void
     */
    public function WriteDecimal($value) {}

    /**
     * @param \System\Guid $value
     * @return void
     */
    public function WriteGuid($value) {}

    /**
     * @param \System\DateTime $value
     * @return void
     */
    public function WriteDateTime($value) {}

    /**
     * @param int $reference
     * @param bool $isSmall
     * @return void
     */
    public function WriteReference($reference, $isSmall) {}

    /**
     * @param array $value
     * @return void
     */
    public function WriteUTF16($value) {}

    /**
     * @param string $value
     * @return void
     */
    public function WriteSerializedString($value) {}

    /**
     * @param string $value
     * @return void
     */
    public function WriteUserString($value) {}

    /**
     * @param string $value
     * @param bool $allowUnpairedSurrogates
     * @return void
     */
    public function WriteUTF8($value, $allowUnpairedSurrogates = null) {}

    /**
     * @param int $value
     * @return void
     */
    public function WriteCompressedSignedInteger($value) {}

    /**
     * @param int $value
     * @return void
     */
    public function WriteCompressedInteger($value) {}

    /**
     * @param \System\Object $value
     * @return void
     */
    public function WriteConstant($value) {}

}
