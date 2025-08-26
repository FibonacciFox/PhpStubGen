<?php
declare(strict_types=1);

namespace MySqlConnector;

/**
 * Stub generated from .NET type MySqlConnector.MySqlDateTime
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a MySQL date/time value. This type can be used to store DATETIME values such as 0000-00-00 that can be stored in MySQL (when is true) but can't be stored in a  value.
 */
class MySqlDateTime extends \System\ValueType implements \System\IComparable, \System\IConvertible
{
    /**
     * @var bool
     * Returns true if this value is a valid .
     */
    public $IsValidDateTime;

    /**
     * @var int
     * Gets or sets the year.
     */
    public $Year;

    /**
     * @var int
     * Gets or sets the month.
     */
    public $Month;

    /**
     * @var int
     * Gets or sets the day of the month.
     */
    public $Day;

    /**
     * @var int
     * Gets or sets the hour.
     */
    public $Hour;

    /**
     * @var int
     * Gets or sets the minute.
     */
    public $Minute;

    /**
     * @var int
     * Gets or sets the second.
     */
    public $Second;

    /**
     * @var int
     * Gets or sets the microseconds.
     */
    public $Microsecond;

    /**
     * @var int
     * Gets or sets the milliseconds.
     */
    public $Millisecond;

    /**
     * Returns a  value (if  is true), or throws a .
     * @return \System\DateTime
     */
    public function GetDateTime() {}

    /**
     * Converts this object to a .
     * @return string
     */
    public function ToString() {}

    /**
     * Returns true if this  is equal to .
     * @param \System\Object $obj The object to compare against for equality.
     * @return bool true if the objects are equal, otherwise false.
     */
    public function Equals($obj) {}

    /**
     * Returns a hash code for this instance.
     * @return int
     */
    public function GetHashCode() {}

    /**
     * @param \System\Object $obj
     * @return int
     */
    public function CompareTo($obj) {}

    /**
     * @return \System\TypeCode
     */
    public function GetTypeCode() {}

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
