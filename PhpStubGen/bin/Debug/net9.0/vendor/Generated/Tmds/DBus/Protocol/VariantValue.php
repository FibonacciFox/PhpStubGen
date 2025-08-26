<?php
declare(strict_types=1);

namespace Tmds\DBus\Protocol;

/**
 * Stub generated from .NET type Tmds.DBus.Protocol.VariantValue
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class VariantValue extends \System\ValueType
{
    /**
     * @var \Tmds\DBus\Protocol\VariantValueType
     */
    public $Type;

    /**
     * @var int
     */
    public $Count;

    /**
     * @var \Tmds\DBus\Protocol\VariantValueType
     */
    public $ItemType;

    /**
     * @var \Tmds\DBus\Protocol\VariantValueType
     */
    public $KeyType;

    /**
     * @var \Tmds\DBus\Protocol\VariantValueType
     */
    public $ValueType;

    /**
     * @method \Tmds\DBus\Protocol\VariantValue Struct(\Tmds\DBus\Protocol\VariantValue $item1, \Tmds\DBus\Protocol\VariantValue $item2)
     * @method \Tmds\DBus\Protocol\VariantValue Struct(\Tmds\DBus\Protocol\VariantValue $item1, \Tmds\DBus\Protocol\VariantValue $item2, \Tmds\DBus\Protocol\VariantValue $item3)
     * @method \Tmds\DBus\Protocol\VariantValue Struct(\Tmds\DBus\Protocol\VariantValue $item1, \Tmds\DBus\Protocol\VariantValue $item2, \Tmds\DBus\Protocol\VariantValue $item3, \Tmds\DBus\Protocol\VariantValue $item4)
     * @method \Tmds\DBus\Protocol\VariantValue Struct(\Tmds\DBus\Protocol\VariantValue $item1, \Tmds\DBus\Protocol\VariantValue $item2, \Tmds\DBus\Protocol\VariantValue $item3, \Tmds\DBus\Protocol\VariantValue $item4, \Tmds\DBus\Protocol\VariantValue $item5)
     * @method \Tmds\DBus\Protocol\VariantValue Struct(\Tmds\DBus\Protocol\VariantValue $item1, \Tmds\DBus\Protocol\VariantValue $item2, \Tmds\DBus\Protocol\VariantValue $item3, \Tmds\DBus\Protocol\VariantValue $item4, \Tmds\DBus\Protocol\VariantValue $item5, \Tmds\DBus\Protocol\VariantValue $item6)
     * @method \Tmds\DBus\Protocol\VariantValue Struct(\Tmds\DBus\Protocol\VariantValue $item1, \Tmds\DBus\Protocol\VariantValue $item2, \Tmds\DBus\Protocol\VariantValue $item3, \Tmds\DBus\Protocol\VariantValue $item4, \Tmds\DBus\Protocol\VariantValue $item5, \Tmds\DBus\Protocol\VariantValue $item6, \Tmds\DBus\Protocol\VariantValue $item7)
     * @method \Tmds\DBus\Protocol\VariantValue Struct(\Tmds\DBus\Protocol\VariantValue $item1, \Tmds\DBus\Protocol\VariantValue $item2, \Tmds\DBus\Protocol\VariantValue $item3, \Tmds\DBus\Protocol\VariantValue $item4, \Tmds\DBus\Protocol\VariantValue $item5, \Tmds\DBus\Protocol\VariantValue $item6, \Tmds\DBus\Protocol\VariantValue $item7, \Tmds\DBus\Protocol\VariantValue $item8)
     * @method \Tmds\DBus\Protocol\VariantValue Struct(\Tmds\DBus\Protocol\VariantValue $item1, \Tmds\DBus\Protocol\VariantValue $item2, \Tmds\DBus\Protocol\VariantValue $item3, \Tmds\DBus\Protocol\VariantValue $item4, \Tmds\DBus\Protocol\VariantValue $item5, \Tmds\DBus\Protocol\VariantValue $item6, \Tmds\DBus\Protocol\VariantValue $item7, \Tmds\DBus\Protocol\VariantValue $item8, \Tmds\DBus\Protocol\VariantValue $item9)
     * @method \Tmds\DBus\Protocol\VariantValue Struct(\Tmds\DBus\Protocol\VariantValue $item1, \Tmds\DBus\Protocol\VariantValue $item2, \Tmds\DBus\Protocol\VariantValue $item3, \Tmds\DBus\Protocol\VariantValue $item4, \Tmds\DBus\Protocol\VariantValue $item5, \Tmds\DBus\Protocol\VariantValue $item6, \Tmds\DBus\Protocol\VariantValue $item7, \Tmds\DBus\Protocol\VariantValue $item8, \Tmds\DBus\Protocol\VariantValue $item9, \Tmds\DBus\Protocol\VariantValue $item10)
     * @method \Tmds\DBus\Protocol\VariantValue Array(array $items)
     * @method \Tmds\DBus\Protocol\VariantValue Array(array $items)
     * @method \Tmds\DBus\Protocol\VariantValue Array(array $items)
     * @method \Tmds\DBus\Protocol\VariantValue Array(array $items)
     * @method \Tmds\DBus\Protocol\VariantValue Array(array $items)
     * @method \Tmds\DBus\Protocol\VariantValue Array(array $items)
     * @method \Tmds\DBus\Protocol\VariantValue Array(array $items)
     * @method \Tmds\DBus\Protocol\VariantValue Array(array $items)
     * @method \Tmds\DBus\Protocol\VariantValue Array(array $items)
     * @method \Tmds\DBus\Protocol\VariantValue Array(array $items)
     * @method \Tmds\DBus\Protocol\VariantValue Array(array $items)
     * @method \Tmds\DBus\Protocol\VariantValue Array(array $items)
     * @method string ToString(bool $includeTypeSuffix)
     * @method bool Equals(\Tmds\DBus\Protocol\VariantValue $other)
     */
    /**
     * @return \Tmds\DBus\Protocol\VariantValue
     */
    public function GetVariantValue() {}

    /**
     * @return int
     */
    public function GetByte() {}

    /**
     * @return bool
     */
    public function GetBool() {}

    /**
     * @return int
     */
    public function GetInt16() {}

    /**
     * @return int
     */
    public function GetUInt16() {}

    /**
     * @return int
     */
    public function GetInt32() {}

    /**
     * @return int
     */
    public function GetUInt32() {}

    /**
     * @return int
     */
    public function GetInt64() {}

    /**
     * @return int
     */
    public function GetUInt64() {}

    /**
     * @return string
     */
    public function GetString() {}

    /**
     * @return string
     */
    public function GetObjectPath() {}

    /**
     * @return string
     */
    public function GetObjectPathAsString() {}

    /**
     * @return \Tmds\DBus\Protocol\Signature
     */
    public function GetSignature() {}

    /**
     * @return float
     */
    public function GetDouble() {}

    /**
     * @param int $i
     * @return \Tmds\DBus\Protocol\VariantValue
     */
    public function GetItem($i) {}

    /**
     * @param int $value
     * @return \Tmds\DBus\Protocol\VariantValue
     */
    public static function Byte($value) {}

    /**
     * @param bool $value
     * @return \Tmds\DBus\Protocol\VariantValue
     */
    public static function Bool($value) {}

    /**
     * @param int $value
     * @return \Tmds\DBus\Protocol\VariantValue
     */
    public static function Int16($value) {}

    /**
     * @param int $value
     * @return \Tmds\DBus\Protocol\VariantValue
     */
    public static function UInt16($value) {}

    /**
     * @param int $value
     * @return \Tmds\DBus\Protocol\VariantValue
     */
    public static function Int32($value) {}

    /**
     * @param int $value
     * @return \Tmds\DBus\Protocol\VariantValue
     */
    public static function UInt32($value) {}

    /**
     * @param int $value
     * @return \Tmds\DBus\Protocol\VariantValue
     */
    public static function Int64($value) {}

    /**
     * @param int $value
     * @return \Tmds\DBus\Protocol\VariantValue
     */
    public static function UInt64($value) {}

    /**
     * @param float $value
     * @return \Tmds\DBus\Protocol\VariantValue
     */
    public static function Double($value) {}

    /**
     * @param \Tmds\DBus\Protocol\ObjectPath $value
     * @return \Tmds\DBus\Protocol\VariantValue
     */
    public static function ObjectPath($value) {}

    /**
     * @param \Tmds\DBus\Protocol\Signature $value
     * @return \Tmds\DBus\Protocol\VariantValue
     */
    public static function Signature($value) {}

    /**
     * @param string $value
     * @return \Tmds\DBus\Protocol\VariantValue
     */
    public static function String($value) {}

    /**
     * @param \System\Runtime\InteropServices\SafeHandle $handle
     * @return \Tmds\DBus\Protocol\VariantValue
     */
    public static function UnixFd($handle) {}

    /**
     * @param \Tmds\DBus\Protocol\VariantValue $value
     * @return \Tmds\DBus\Protocol\VariantValue
     */
    public static function Variant($value) {}

    /**
     * @param \Tmds\DBus\Protocol\VariantValue $item1
     * @return \Tmds\DBus\Protocol\VariantValue
     */
    public static function Struct($item1) {}

    /**
     * @param array $items
     * @return \Tmds\DBus\Protocol\VariantValue
     */
    public static function Array($items) {}

    /**
     * @param array $items
     * @return \Tmds\DBus\Protocol\VariantValue
     */
    public static function ArrayOfVariant($items) {}

    /**
     * @return string
     */
    public function ToString() {}

    /**
     * @param \System\Object $obj
     * @return bool
     */
    public function Equals($obj) {}

    /**
     * @return int
     */
    public function GetHashCode() {}

}
