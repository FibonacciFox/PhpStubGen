<?php
declare(strict_types=1);

namespace System\Reflection\Metadata;

/**
 * Stub generated from .NET type System.Reflection.Metadata.BlobWriter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class BlobWriter extends \System\ValueType
{
    /**
     * @var int
     */
    public $Offset;

    /**
     * @var int
     */
    public $Length;

    /**
     * @var int
     */
    public $RemainingBytes;

    /**
     * @var \System\Reflection\Metadata\Blob
     */
    public $Blob;

    /**
     * @method array ToArray(int $start, int $byteCount)
     * @method void WriteBytes(int $value, int $byteCount)
     * @method int WriteBytes(\System\IO\Stream $source, int $byteCount)
     * @method void WriteBytes(array $buffer)
     * @method void WriteBytes(array $buffer, int $start, int $byteCount)
     * @method void WriteUTF16(string $value)
     */
    /**
     * @param \System\Reflection\Metadata\BlobWriter $other
     * @return bool
     */
    public function ContentEquals($other) {}

    /**
     * @return array
     */
    public function ToArray() {}

    /**
     * @param \System\Reflection\Metadata\BlobBuilder $source
     * @return void
     */
    public function WriteBytes($source) {}

    /**
     * @param int $offset
     * @return void
     */
    public function PadTo($offset) {}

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
     * @param string $str
     * @return void
     */
    public function WriteSerializedString($str) {}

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
    public function WriteUTF8($value, $allowUnpairedSurrogates) {}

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

    /**
     * @return void
     */
    public function Clear() {}

}
