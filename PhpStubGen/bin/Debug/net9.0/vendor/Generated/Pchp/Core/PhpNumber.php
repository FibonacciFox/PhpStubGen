<?php
declare(strict_types=1);

namespace Pchp\Core;

/**
 * Stub generated from .NET type Pchp.Core.PhpNumber
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class PhpNumber extends \System\ValueType implements \Pchp\Core\IPhpConvertible
{
    /**
     * @var bool
     * Gets value indicating the number is a floating point number.
     */
    public $IsDouble;

    /**
     * @var bool
     * Gets value indicating the number is an integer.
     */
    public $IsLong;

    /**
     * @var int
     * Gets the long field of the number. Does not perform a conversion, expects the number is of type long.
     */
    public $Long;

    /**
     * @var float
     * Gets the double field of the number. Does not perform a conversion, expects the number is of type double.
     */
    public $Double;

    /**
     * @method bool Equals(\System\Object $obj)
     * @method int CompareTo(float $dx)
     * @method int CompareTo(int $lx)
     * @method float Add(int $x, float $y)
     * @method \Pchp\Core\PhpNumber Add(\Pchp\Core\PhpValue $x, int $y)
     * @method float Add(\Pchp\Core\PhpValue $x, float $y)
     * @method \Pchp\Core\PhpNumber Add(int $x, \Pchp\Core\PhpValue $y)
     * @method float Add(float $x, \Pchp\Core\PhpValue $y)
     * @method \Pchp\Core\PhpValue Add(\Pchp\Core\PhpValue $x, \Pchp\Core\PhpValue $y)
     * @method \Pchp\Core\PhpArray Add(\Pchp\Core\PhpValue $x, \Pchp\Core\PhpArray $y)
     * @method \Pchp\Core\PhpArray Add(\Pchp\Core\PhpArray $x, \Pchp\Core\PhpValue $y)
     * @method float Sub(int $lx, float $dy)
     * @method float Sub(\Pchp\Core\PhpNumber $x, float $dy)
     * @method \Pchp\Core\PhpNumber Sub(\Pchp\Core\PhpValue $x, int $ly)
     * @method float Sub(\Pchp\Core\PhpValue $x, float $dy)
     * @method float Sub(float $dx, \Pchp\Core\PhpValue $y)
     * @method \Pchp\Core\PhpNumber Sub(\Pchp\Core\PhpValue $x, \Pchp\Core\PhpNumber $y)
     * @method \Pchp\Core\PhpNumber Sub(\Pchp\Core\PhpNumber $x, \Pchp\Core\PhpValue $y)
     * @method \Pchp\Core\PhpNumber Sub(\Pchp\Core\PhpValue $x, \Pchp\Core\PhpValue $y)
     * @method \Pchp\Core\PhpNumber Sub(int $lx, \Pchp\Core\PhpValue $y)
     * @method float Multiply(int $lx, float $dy)
     * @method \Pchp\Core\PhpNumber Multiply(int $lx, \Pchp\Core\PhpValue $y)
     * @method float Multiply(float $dx, \Pchp\Core\PhpValue $y)
     * @method \Pchp\Core\PhpNumber Multiply(\Pchp\Core\PhpValue $x, \Pchp\Core\PhpValue $y)
     * @method \Pchp\Core\PhpNumber Multiply(\Pchp\Core\PhpValue $x, int $ly)
     * @method float Multiply(\Pchp\Core\PhpValue $x, float $dy)
     * @method \Pchp\Core\PhpNumber Pow(\Pchp\Core\PhpNumber $x, \Pchp\Core\PhpNumber $y)
     * @method \Pchp\Core\PhpNumber Pow(int $lbase, int $lexp)
     * @method \Pchp\Core\PhpNumber Pow(int $lx, \Pchp\Core\PhpNumber $y)
     * @method \Pchp\Core\PhpNumber Pow(int $lx, \Pchp\Core\PhpValue $y)
     * @method float Pow(float $dx, float $dy)
     * @method float Pow(int $lx, float $dy)
     * @method float Pow(\Pchp\Core\PhpNumber $x, float $dy)
     * @method \Pchp\Core\PhpNumber Pow(\Pchp\Core\PhpNumber $x, \Pchp\Core\PhpValue $y)
     * @method float Pow(float $dx, \Pchp\Core\PhpValue $y)
     * @method int Mod(\Pchp\Core\PhpValue $x, int $ly)
     * @method int Mod(int $lx, \Pchp\Core\PhpValue $y)
     * @method int Mod(int $lx, int $ly)
     * @method \Pchp\Core\PhpNumber Create(float $value)
     */
    /**
     * Value equality comparison, operand must contain the same value as this.
     * @param \Pchp\Core\PhpNumber $other
     * @return bool
     */
    public function Equals($other) {}

    /**
     * Gets non strict comparison with another number.
     * @param \Pchp\Core\PhpNumber $other
     * @return int
     */
    public function CompareTo($other) {}

    /**
     * Implements + operator on numbers.
     * @param int $x First operand.
     * @param int $y Second operand.
     * @return \Pchp\Core\PhpNumber
     */
    public static function Add($x, $y) {}

    /**
     * Subtract operator.
     * @param int $lx
     * @param int $ly
     * @return \Pchp\Core\PhpNumber
     */
    public static function Sub($lx, $ly) {}

    /**
     * Unary minus operator for int64.
     * @param int $lx
     * @return \Pchp\Core\PhpNumber
     */
    public static function Minus($lx) {}

    /**
     * Multiplies two long numbers with eventual overflow to double.
     * @param int $lx
     * @param int $ly
     * @return \Pchp\Core\PhpNumber
     */
    public static function Multiply($lx, $ly) {}

    /**
     * @param \Pchp\Core\PhpValue $x
     * @param \Pchp\Core\PhpValue $y
     * @return \Pchp\Core\PhpNumber
     */
    public static function Pow($x, $y) {}

    /**
     * Gets remainder of two numbers.
     * @param \Pchp\Core\PhpValue $x
     * @param \Pchp\Core\PhpValue $y
     * @return int
     */
    public static function Mod($x, $y) {}

    /**
     * @return bool
     */
    public function IsEmpty() {}

    /**
     * @return \stdClass
     */
    public function ToObject() {}

    /**
     * @return \Pchp\Core\PhpValue
     */
    public function ToPhpValue() {}

    /**
     * @param int $value
     * @return \Pchp\Core\PhpNumber
     */
    public static function Create($value) {}

    /**
     * @return int
     */
    public function GetHashCode() {}

    /**
     * @return float
     */
    public function ToDouble() {}

    /**
     * @return int
     */
    public function ToLong() {}

    /**
     * @return bool
     */
    public function ToBoolean() {}

    /**
     * Gets string representation of the number.
     * @return string
     */
    public function ToString() {}

    /**
     * @return \System\Object
     */
    public function ToClass() {}

    /**
     * @return \Pchp\Core\PhpArray
     */
    public function ToArray() {}

}
