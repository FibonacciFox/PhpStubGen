<?php
declare(strict_types=1);

namespace Newtonsoft\Json\Linq;

/**
 * Stub generated from .NET type Newtonsoft.Json.Linq.JValue
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a value in JSON (string, integer, date, etc).
 */
class JValue extends \Newtonsoft\Json\Linq\JToken implements \System\IFormattable, \System\IComparable, \System\IConvertible
{
    /**
     * @var bool
     * Gets a value indicating whether this token has child tokens.
     */
    public $HasValues;

    /**
     * @var \Newtonsoft\Json\Linq\JTokenType
     * Gets the node type for this .
     */
    public $Type;

    /**
     * @var \System\Object
     * Gets or sets the underlying token value.
     */
    public $Value;

    /**
     * @method bool Equals(\System\Object $obj)
     * @method string ToString(string $format)
     * @method string ToString(\System\IFormatProvider $formatProvider)
     * @method string ToString(string $format, \System\IFormatProvider $formatProvider)
     */
    /**
     * Writes this token to a  asynchronously.
     * @param \Newtonsoft\Json\JsonWriter $writer A  into which this method will write.
     * @param \System\Threading\CancellationToken $cancellationToken The token to monitor for cancellation requests.
     * @param array $converters A collection of  which will be used when writing the token.
     * @return \System\Threading\Tasks\Task A  that represents the asynchronous write operation.
     */
    public function WriteToAsync($writer, $cancellationToken, $converters) {}

    /**
     * Creates a  comment with the given value.
     * @param string $value The value.
     * @return \Newtonsoft\Json\Linq\JValue A  comment with the given value.
     */
    public static function CreateComment($value) {}

    /**
     * Creates a  string with the given value.
     * @param string $value The value.
     * @return \Newtonsoft\Json\Linq\JValue A  string with the given value.
     */
    public static function CreateString($value) {}

    /**
     * Creates a  null value.
     * @return \Newtonsoft\Json\Linq\JValue A  null value.
     */
    public static function CreateNull() {}

    /**
     * Creates a  undefined value.
     * @return \Newtonsoft\Json\Linq\JValue A  undefined value.
     */
    public static function CreateUndefined() {}

    /**
     * Writes this token to a .
     * @param \Newtonsoft\Json\JsonWriter $writer A  into which this method will write.
     * @param array $converters A collection of s which will be used when writing the token.
     * @return void
     */
    public function WriteTo($writer, $converters) {}

    /**
     * Indicates whether the current object is equal to another object of the same type.
     * @param \Newtonsoft\Json\Linq\JValue $other An object to compare with this object.
     * @return bool true if the current object is equal to the  parameter; otherwise, false.
     */
    public function Equals($other) {}

    /**
     * Serves as a hash function for a particular type.
     * @return int A hash code for the current .
     */
    public function GetHashCode() {}

    /**
     * Returns a  that represents this instance.
     * @return string A  that represents this instance.
     */
    public function ToString() {}

    /**
     * Compares the current instance with another object of the same type and returns an integer that indicates whether the current instance precedes, follows, or occurs in the same position in the sort order as the other object.
     * @param \Newtonsoft\Json\Linq\JValue $obj An object to compare with this instance.
     * @return int A 32-bit signed integer that indicates the relative order of the objects being compared. The return value has these meanings: Value Meaning Less than zero This instance is less than . Zero This instance is equal to . Greater than zero This instance is greater than .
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
