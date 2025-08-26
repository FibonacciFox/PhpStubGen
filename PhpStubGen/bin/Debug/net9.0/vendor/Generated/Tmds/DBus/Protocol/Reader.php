<?php
declare(strict_types=1);

namespace Tmds\DBus\Protocol;

/**
 * Stub generated from .NET type Tmds.DBus.Protocol.Reader
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class Reader extends \System\ValueType
{
    /**
     * @method void ReadSignature(string $expected)
     */
    /**
     * @return array
     */
    public function ReadArrayOfByte() {}

    /**
     * @return array
     */
    public function ReadArrayOfBool() {}

    /**
     * @return array
     */
    public function ReadArrayOfInt16() {}

    /**
     * @return array
     */
    public function ReadArrayOfUInt16() {}

    /**
     * @return array
     */
    public function ReadArrayOfInt32() {}

    /**
     * @return array
     */
    public function ReadArrayOfUInt32() {}

    /**
     * @return array
     */
    public function ReadArrayOfInt64() {}

    /**
     * @return array
     */
    public function ReadArrayOfUInt64() {}

    /**
     * @return array
     */
    public function ReadArrayOfDouble() {}

    /**
     * @return array
     */
    public function ReadArrayOfString() {}

    /**
     * @return array
     */
    public function ReadArrayOfObjectPath() {}

    /**
     * @return array
     */
    public function ReadArrayOfSignature() {}

    /**
     * @return array
     */
    public function ReadArrayOfVariantValue() {}

    /**
     * @return int
     */
    public function ReadByte() {}

    /**
     * @return bool
     */
    public function ReadBool() {}

    /**
     * @return int
     */
    public function ReadUInt16() {}

    /**
     * @return int
     */
    public function ReadInt16() {}

    /**
     * @return int
     */
    public function ReadUInt32() {}

    /**
     * @return int
     */
    public function ReadInt32() {}

    /**
     * @return int
     */
    public function ReadUInt64() {}

    /**
     * @return int
     */
    public function ReadInt64() {}

    /**
     * @return float
     */
    public function ReadDouble() {}

    /**
     * @return \Tmds\DBus\Protocol\Signature
     */
    public function ReadSignature() {}

    /**
     * @return \Tmds\DBus\Protocol\ObjectPath
     */
    public function ReadObjectPath() {}

    /**
     * @return string
     */
    public function ReadObjectPathAsString() {}

    /**
     * @return string
     */
    public function ReadString() {}

    /**
     * @return string
     */
    public function ReadSignatureAsString() {}

    /**
     * @return void
     */
    public function AlignStruct() {}

    /**
     * @param \Tmds\DBus\Protocol\DBusType $elementType
     * @return \Tmds\DBus\Protocol\ArrayEnd
     */
    public function ReadArrayStart($elementType) {}

    /**
     * @param \Tmds\DBus\Protocol\ArrayEnd $iterator
     * @return bool
     */
    public function HasNext($iterator) {}

    /**
     * @param \Tmds\DBus\Protocol\ArrayEnd $end
     * @return void
     */
    public function SkipTo($end) {}

    /**
     * @return \Tmds\DBus\Protocol\ArrayEnd
     */
    public function ReadDictionaryStart() {}

    /**
     * @return \System\IntPtr
     */
    public function ReadHandleRaw() {}

    /**
     * @return \Tmds\DBus\Protocol\VariantValue
     */
    public function ReadVariantValue() {}

}
