<?php
declare(strict_types=1);

namespace System;

/**
 * Stub generated from .NET type System.Enum
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class Enum extends \System\ValueType implements \System\IComparable, \System\ISpanFormattable, \System\IConvertible
{
    /**
     * @method \System\Object Parse(\System\Type $enumType, string $value, bool $ignoreCase)
     * @method string ToString(string $format)
     * @method string ToString(\System\IFormatProvider $provider)
     * @method string ToString(string $format, \System\IFormatProvider $provider)
     * @method \System\Object ToObject(\System\Type $enumType, int $value)
     * @method \System\Object ToObject(\System\Type $enumType, int $value)
     * @method \System\Object ToObject(\System\Type $enumType, int $value)
     * @method \System\Object ToObject(\System\Type $enumType, int $value)
     * @method \System\Object ToObject(\System\Type $enumType, int $value)
     * @method \System\Object ToObject(\System\Type $enumType, int $value)
     * @method \System\Object ToObject(\System\Type $enumType, int $value)
     * @method \System\Object ToObject(\System\Type $enumType, int $value)
     */
    /**
     * @param \System\Type $enumType
     * @param \System\Object $value
     * @return string
     */
    public static function GetName($enumType, $value) {}

    /**
     * @param \System\Type $enumType
     * @return array
     */
    public static function GetNames($enumType) {}

    /**
     * @param \System\Type $enumType
     * @return \System\Type
     */
    public static function GetUnderlyingType($enumType) {}

    /**
     * @param \System\Type $enumType
     * @return \System\Array
     */
    public static function GetValues($enumType) {}

    /**
     * @param \System\Type $enumType
     * @return \System\Array
     */
    public static function GetValuesAsUnderlyingType($enumType) {}

    /**
     * @param \System\Enum $flag
     * @return bool
     */
    public function HasFlag($flag) {}

    /**
     * @param \System\Type $enumType
     * @param \System\Object $value
     * @return bool
     */
    public static function IsDefined($enumType, $value) {}

    /**
     * @param \System\Type $enumType
     * @param string $value
     * @return \System\Object
     */
    public static function Parse($enumType, $value) {}

    /**
     * @param \System\Object $obj
     * @return bool
     */
    public function Equals($obj) {}

    /**
     * @return int
     */
    public function GetHashCode() {}

    /**
     * @param \System\Object $target
     * @return int
     */
    public function CompareTo($target) {}

    /**
     * @return string
     */
    public function ToString() {}

    /**
     * @param \System\Type $enumType
     * @param \System\Object $value
     * @param string $format
     * @return string
     */
    public static function Format($enumType, $value, $format) {}

    /**
     * @return \System\TypeCode
     */
    public function GetTypeCode() {}

    /**
     * @param \System\Type $enumType
     * @param \System\Object $value
     * @return \System\Object
     */
    public static function ToObject($enumType, $value) {}

    /**
     * @param \System\IFormatProvider $provider
     * @return bool
     */
    public function ToBoolean($provider) {}

    /**
     * @param \System\IFormatProvider $provider
     * @return \System\Char
     */
    public function ToChar($provider) {}

    /**
     * @param \System\IFormatProvider $provider
     * @return int
     */
    public function ToSByte($provider) {}

    /**
     * @param \System\IFormatProvider $provider
     * @return int
     */
    public function ToByte($provider) {}

    /**
     * @param \System\IFormatProvider $provider
     * @return int
     */
    public function ToInt16($provider) {}

    /**
     * @param \System\IFormatProvider $provider
     * @return int
     */
    public function ToUInt16($provider) {}

    /**
     * @param \System\IFormatProvider $provider
     * @return int
     */
    public function ToInt32($provider) {}

    /**
     * @param \System\IFormatProvider $provider
     * @return int
     */
    public function ToUInt32($provider) {}

    /**
     * @param \System\IFormatProvider $provider
     * @return int
     */
    public function ToInt64($provider) {}

    /**
     * @param \System\IFormatProvider $provider
     * @return int
     */
    public function ToUInt64($provider) {}

    /**
     * @param \System\IFormatProvider $provider
     * @return float
     */
    public function ToSingle($provider) {}

    /**
     * @param \System\IFormatProvider $provider
     * @return float
     */
    public function ToDouble($provider) {}

    /**
     * @param \System\IFormatProvider $provider
     * @return float
     */
    public function ToDecimal($provider) {}

    /**
     * @param \System\IFormatProvider $provider
     * @return \System\DateTime
     */
    public function ToDateTime($provider) {}

    /**
     * @param \System\Type $conversionType
     * @param \System\IFormatProvider $provider
     * @return \System\Object
     */
    public function ToType($conversionType, $provider) {}

}
