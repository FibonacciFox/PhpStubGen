<?php
declare(strict_types=1);

namespace Tmds\DBus\Protocol;

/**
 * Stub generated from .NET type Tmds.DBus.Protocol.MessageWriter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class MessageWriter extends \System\ValueType
{
    /**
     * @method void WriteArray(array $value)
     * @method void WriteArray(array $value)
     * @method void WriteArray(array $value)
     * @method void WriteArray(array $value)
     * @method void WriteArray(array $value)
     * @method void WriteArray(array $value)
     * @method void WriteArray(array $value)
     * @method void WriteArray(array $value)
     * @method void WriteArray(array $value)
     * @method void WriteArray(array $value)
     * @method void WriteArray(array $value)
     * @method void WriteArray(array $value)
     * @method void WriteArray(array $value)
     * @method void WriteSignature(string $s)
     * @method void WriteObjectPath(\Tmds\DBus\Protocol\ObjectPath $value)
     * @method void WriteDictionary(array $value)
     * @method void WriteVariant(\Tmds\DBus\Protocol\VariantValue $value)
     */
    /**
     * @param array $value
     * @return void
     */
    public function WriteArray($value) {}

    /**
     * @param bool $value
     * @return void
     */
    public function WriteBool($value) {}

    /**
     * @param int $value
     * @return void
     */
    public function WriteByte($value) {}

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
    public function WriteDouble($value) {}

    /**
     * @param string $value
     * @return void
     */
    public function WriteString($value) {}

    /**
     * @param \Tmds\DBus\Protocol\Signature $value
     * @return void
     */
    public function WriteSignature($value) {}

    /**
     * @param string $value
     * @return void
     */
    public function WriteObjectPath($value) {}

    /**
     * @param bool $value
     * @return void
     */
    public function WriteVariantBool($value) {}

    /**
     * @param int $value
     * @return void
     */
    public function WriteVariantByte($value) {}

    /**
     * @param int $value
     * @return void
     */
    public function WriteVariantInt16($value) {}

    /**
     * @param int $value
     * @return void
     */
    public function WriteVariantUInt16($value) {}

    /**
     * @param int $value
     * @return void
     */
    public function WriteVariantInt32($value) {}

    /**
     * @param int $value
     * @return void
     */
    public function WriteVariantUInt32($value) {}

    /**
     * @param int $value
     * @return void
     */
    public function WriteVariantInt64($value) {}

    /**
     * @param int $value
     * @return void
     */
    public function WriteVariantUInt64($value) {}

    /**
     * @param float $value
     * @return void
     */
    public function WriteVariantDouble($value) {}

    /**
     * @param string $value
     * @return void
     */
    public function WriteVariantString($value) {}

    /**
     * @param string $value
     * @return void
     */
    public function WriteVariantSignature($value) {}

    /**
     * @param string $value
     * @return void
     */
    public function WriteVariantObjectPath($value) {}

    /**
     * @return \Tmds\DBus\Protocol\MessageBuffer
     */
    public function CreateMessage() {}

    /**
     * @param \Tmds\DBus\Protocol\DBusType $elementType
     * @return \Tmds\DBus\Protocol\ArrayStart
     */
    public function WriteArrayStart($elementType) {}

    /**
     * @param \Tmds\DBus\Protocol\ArrayStart $start
     * @return void
     */
    public function WriteArrayEnd($start) {}

    /**
     * @return void
     */
    public function WriteStructureStart() {}

    /**
     * @return void
     */
    public function Dispose() {}

    /**
     * @return \Tmds\DBus\Protocol\ArrayStart
     */
    public function WriteDictionaryStart() {}

    /**
     * @param \Tmds\DBus\Protocol\ArrayStart $start
     * @return void
     */
    public function WriteDictionaryEnd($start) {}

    /**
     * @return void
     */
    public function WriteDictionaryEntryStart() {}

    /**
     * @param array $value
     * @return void
     */
    public function WriteDictionary($value) {}

    /**
     * @param \System\Runtime\InteropServices\SafeHandle $value
     * @return void
     */
    public function WriteHandle($value) {}

    /**
     * @param \System\Runtime\InteropServices\SafeHandle $value
     * @return void
     */
    public function WriteVariantHandle($value) {}

    /**
     * @param string $destination
     * @param string $path
     * @param string $interface
     * @param string $member
     * @param string $signature
     * @param \Tmds\DBus\Protocol\MessageFlags $flags
     * @return void
     */
    public function WriteMethodCallHeader($destination = null, $path = null, $interface = null, $member = null, $signature = null, $flags = null) {}

    /**
     * @param string $destination
     * @param string $path
     * @param string $interface
     * @param string $member
     * @param string $signature
     * @return void
     */
    public function WriteSignalHeader($destination = null, $path = null, $interface = null, $member = null, $signature = null) {}

    /**
     * @param \Tmds\DBus\Protocol\Variant $value
     * @return void
     */
    public function WriteVariant($value) {}

}
