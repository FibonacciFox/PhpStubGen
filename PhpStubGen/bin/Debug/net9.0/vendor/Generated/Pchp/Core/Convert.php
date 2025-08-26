<?php
declare(strict_types=1);

namespace Pchp\Core;

/**
 * Stub generated from .NET type Pchp.Core.Convert
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class Convert
{
    /**
     * @method string ToString(int $value)
     * @method string ToString(int $value)
     * @method string ToString(float $value)
     * @method string ToString(\Pchp\Core\IPhpConvertible $value)
     * @method string ToString(\System\Object $value)
     * @method string ToString(\Pchp\Core\PhpString $value, \Pchp\Core\Context $ctx)
     * @method string ToString(array $value, \Pchp\Core\Context $ctx)
     * @method array ToBytes(string $value, \Pchp\Core\Context $ctx)
     * @method array ToBytes(\Pchp\Core\PhpValue $value, \Pchp\Core\Context $ctx)
     * @method \System\Char ToChar(\Pchp\Core\PhpValue $value)
     * @method \System\Char ToChar(int $value)
     * @method \System\Char ToChar(float $value)
     * @method bool ToBoolean(array $value)
     * @method bool ToBoolean(array $value)
     * @method bool ToBoolean(\Pchp\Core\PhpString $value)
     * @method bool ToBoolean(\System\Object $value)
     * @method bool ToBoolean(\Pchp\Core\IPhpConvertible $value)
     * @method \Pchp\Core\PhpArray ToArray(\System\Object $obj)
     * @method \Pchp\Core\PhpArray ToArray(int $value)
     * @method \Pchp\Core\PhpArray ToArray(float $value)
     * @method \Pchp\Core\PhpArray ToArray(bool $value)
     * @method \Pchp\Core\PhpArray ToArray(\Pchp\Core\IPhpConvertible $value)
     * @method \stdClass ToObject(int $value)
     * @method \stdClass ToObject(float $value)
     * @method \stdClass ToObject(string $value)
     * @method \stdClass ToObject(array $value)
     * @method \stdClass ToObject(\Pchp\Core\PhpString $value)
     * @method \System\Object ToObject(\Pchp\Core\IPhpConvertible $value)
     * @method \System\Object ToClass(\Pchp\Core\IPhpArray $array)
     * @method \Pchp\Core\IPhpCallable AsCallable(string $value, \System\RuntimeTypeHandle $callerCtx, \System\Object $callerObj)
     * @method \Pchp\Core\IPhpCallable AsCallable(\Pchp\Core\PhpArray $array, \System\RuntimeTypeHandle $callerCtx, \System\Object $callerObj)
     * @method \Pchp\Core\PhpNumber ToNumber(\Pchp\Core\PhpValue $value)
     * @method \Pchp\Core\PhpNumber ToNumber(\Pchp\Core\PhpString $value)
     * @method int ToLong(\System\Object $obj)
     * @method float ToDouble(\System\Object $obj)
     */
    /**
     * Gets string representation of a boolean value (according to PHP, it is "1" or "").
     * @param bool $value
     * @return string
     */
    public static function ToString($value) {}

    /**
     * Converts mutable string to byte[].
     * @param \Pchp\Core\PhpString $value
     * @param \Pchp\Core\Context $ctx
     * @return array
     */
    public static function ToBytes($value, $ctx) {}

    /**
     * Converts string to a single character.
     * @param string $str The string to convert.
     * @return \System\Char The first character of the string.
     */
    public static function ToChar($str) {}

    /**
     * Converts string to boolean according to PHP.
     * @param string $value
     * @return bool
     */
    public static function ToBoolean($value) {}

    /**
     * Gets underlaying class instance or null.
     * @param \Pchp\Core\PhpValue $value
     * @return \System\Object
     */
    public static function AsObject($value) {}

    /**
     * Converts value to an array.
     * @param \Pchp\Core\PhpValue $value
     * @return \Pchp\Core\PhpArray
     */
    public static function ToArray($value) {}

    /**
     * Casts value to  or null.
     * @param \Pchp\Core\PhpValue $value
     * @return \Pchp\Core\PhpArray
     */
    public static function AsArray($value) {}

    /**
     * Creates  from object's properties.
     * @param \System\Object $obj Object instance.
     * @return \Pchp\Core\PhpArray Array containing given object properties keyed according to PHP specifications.
     */
    public static function ClassToArray($obj) {}

    /**
     * Gets the underlying PHP string if present, a new PHP string representing the value otherwise.
     * @param \Pchp\Core\PhpValue $value
     * @param \Pchp\Core\Context $ctx
     * @return \Pchp\Core\PhpString
     */
    public static function ToPhpString($value, $ctx) {}

    /**
     * @param bool $value
     * @return \stdClass
     */
    public static function ToObject($value) {}

    /**
     * Converts given value to a class object.
     * @param \Pchp\Core\PhpValue $value
     * @return \System\Object
     */
    public static function ToClass($value) {}

    /**
     * Gets value as a callable object that can be invoked dynamically.
     * @param \Pchp\Core\PhpValue $value
     * @param \System\RuntimeTypeHandle $callerCtx
     * @param \System\Object $callerObj
     * @return \Pchp\Core\IPhpCallable
     */
    public static function AsCallable($value, $callerCtx, $callerObj) {}

    /**
     * @param \System\Object $obj
     * @param \System\RuntimeTypeHandle $callerCtx
     * @param \System\Object $callerObj
     * @return \Pchp\Core\IPhpCallable
     */
    public static function ClassAsCallable($obj, $callerCtx, $callerObj) {}

    /**
     * Resolves whether given instance  is of given type .
     * @param \System\Object $obj Value to be checked.
     * @param \Pchp\Core\Reflection\PhpTypeInfo $tinfo Type descriptor.
     * @return bool Whether  is of type .
     */
    public static function IsInstanceOf($obj, $tinfo) {}

    /**
     * Converts given string to a number.
     * @param string $str
     * @return \Pchp\Core\PhpNumber
     */
    public static function ToNumber($str) {}

    /**
     * @param string $value
     * @return int
     */
    public static function ToLong($value) {}

    /**
     * @param string $value
     * @return float
     */
    public static function ToDouble($value) {}

    /**
     * Converts given value to an array key.
     * @param \Pchp\Core\PhpValue $value
     * @return \Pchp\Core\IntStringKey
     */
    public static function ToIntStringKey($value) {}

    /**
     * Converts a string to an appropriate integer.
     * @param string $str The string in "{0 | -?[1-9][0-9]*}" format.
     * @return \Pchp\Core\IntStringKey The array key (integer or string).
     */
    public static function StringToArrayKey($str) {}

    /**
     * Converts a character to a digit.
     * @param \System\Char $c The character [0-9A-Za-z].
     * @return int The digit represented by the character or on non-alpha-numeric characters.
     */
    public static function AlphaNumericToDigit($c) {}

    /**
     * Converts a string to long integer using conversion algorithm in a manner of PHP.
     * @param string $str The string to convert.
     * @return int The result of conversion.
     */
    public static function StringToLongInteger($str) {}

    /**
     * Converts a string to double using conversion algorithm in a manner of PHP.
     * @param string $str The string to convert.
     * @return float The result of conversion.
     */
    public static function StringToDouble($str) {}

    /**
     * Converts a value to . Supports - implicit conversions from an object (like PHP DateTime) - conversions from .
     * @param \Pchp\Core\PhpValue $value
     * @return \System\DateTime
     */
    public static function ToDateTime($value) {}

}
