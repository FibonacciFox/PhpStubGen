<?php
declare(strict_types=1);

namespace Rationals;

/**
 * Stub generated from .NET type Rationals.Rational
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Rational number.
 */
class Rational extends \System\ValueType implements \System\IComparable, \System\IFormattable
{
    /**
     * @var \System\Numerics\BigInteger
     * Numerator part of the rational number.
     */
    public $Numerator;

    /**
     * @var \System\Numerics\BigInteger
     * Denominator part of the rational number.
     */
    public $Denominator;

    /**
     * @var \Rationals\Rational
     * Cannonical form is irreducible fraction where denominator is always positive.
     */
    public $CanonicalForm;

    /**
     * @var bool
     * True if the number is equal to zero.
     */
    public $IsZero;

    /**
     * @var bool
     * True if the number is equal to one.
     */
    public $IsOne;

    /**
     * @var bool
     * True if the value is not a number.
     */
    public $IsNaN;

    /**
     * @var int
     * Gets a number that indicates the sign (negative, positive, or zero) of the rational number.
     */
    public $Sign;

    /**
     * @var bool
     * Indicates whether the value of the rational number is a power of two.
     */
    public $IsPowerOfTwo;

    /**
     * @var int
     * Represents the exponent of 10 if the number was written in scientific notation.
     */
    public $Magnitude;

    /**
     * @var \System\Numerics\BigInteger
     * Whole part of the rational number, see also .
     */
    public $WholePart;

    /**
     * @var \Rationals\Rational
     * Fractional part of the rational number, see also .
     */
    public $FractionPart;

    /**
     * @method \Rationals\Rational Approximate(float $input, float $tolerance)
     * @method \Rationals\Rational Approximate(float $input, float $tolerance)
     * @method int CompareTo(\System\Numerics\BigInteger $other)
     * @method int CompareTo(int $other)
     * @method int CompareTo(int $other)
     * @method int CompareTo(int $other)
     * @method int CompareTo(\Rationals\Rational $other)
     * @method int CompareTo(int $other)
     * @method int CompareTo(int $other)
     * @method int CompareTo(int $other)
     * @method int CompareTo(int $other)
     * @method int CompareTo(int $other)
     * @method bool Equals(int $other)
     * @method bool Equals(int $other)
     * @method bool Equals(int $other)
     * @method bool Equals(\Rationals\Rational $other)
     * @method bool Equals(int $other)
     * @method bool Equals(int $other)
     * @method bool Equals(int $other)
     * @method bool Equals(int $other)
     * @method bool Equals(int $other)
     * @method bool Equals(\System\Object $other)
     * @method string ToString(string $format, \System\IFormatProvider $formatProvider)
     * @method string ToString(string $format)
     * @method float Log(\Rationals\Rational $p, float $baseValue)
     * @method \Rationals\Rational Parse(string $value, \System\Globalization\NumberStyles $style)
     * @method \Rationals\Rational Parse(string $value, \System\IFormatProvider $provider)
     * @method \Rationals\Rational Parse(string $value, \System\Globalization\NumberStyles $style, \System\IFormatProvider $provider)
     * @method \Rationals\Rational ParseDecimal(string $value, \System\Globalization\NumberStyles $style, float $tolerance)
     * @method \Rationals\Rational ParseDecimal(string $value, \System\IFormatProvider $provider, float $tolerance)
     * @method \Rationals\Rational ParseDecimal(string $value, \System\Globalization\NumberStyles $style, \System\IFormatProvider $provider, float $tolerance)
     */
    /**
     * Approximates given decimal number as a rational number. If a higher tolerance is given, simpler decimal might be returned.
     * @param float $input Input decimal
     * @param float $tolerance Optional tolerance
     * @return \Rationals\Rational Output rational
     */
    public static function Approximate($input, $tolerance = null) {}

    /**
     * @param \System\Object $obj
     * @return int
     */
    public function CompareTo($obj) {}

    /**
     * @param \System\Numerics\BigInteger $other
     * @return bool
     */
    public function Equals($other) {}

    /**
     * @return int
     */
    public function GetHashCode() {}

    /**
     * @return string
     */
    public function ToString() {}

    /**
     * Multiplicative inverse of the rational number.
     * @param \Rationals\Rational $p
     * @return \Rationals\Rational
     */
    public static function Invert($p) {}

    /**
     * Additive inverse of the rational number.
     * @param \Rationals\Rational $p
     * @return \Rationals\Rational
     */
    public static function Negate($p) {}

    /**
     * Returns the sum of the two numbers.
     * @param \Rationals\Rational $left
     * @param \Rationals\Rational $right
     * @return \Rationals\Rational
     */
    public static function Add($left, $right) {}

    /**
     * Subtracts one number from another and returns result.
     * @param \Rationals\Rational $left
     * @param \Rationals\Rational $right
     * @return \Rationals\Rational
     */
    public static function Subtract($left, $right) {}

    /**
     * Returns product of the two numbers.
     * @param \Rationals\Rational $left
     * @param \Rationals\Rational $right
     * @return \Rationals\Rational
     */
    public static function Multiply($left, $right) {}

    /**
     * Divides one number by another and returns result.
     * @param \Rationals\Rational $left
     * @param \Rationals\Rational $right
     * @return \Rationals\Rational
     */
    public static function Divide($left, $right) {}

    /**
     * Exponentiation of the rational number to the given integer exponent.
     * @param \Rationals\Rational $number
     * @param int $exponent
     * @return \Rationals\Rational
     */
    public static function Pow($number, $exponent) {}

    /**
     * Gets the absolute value of the rational number.
     * @param \Rationals\Rational $p
     * @return \Rationals\Rational
     */
    public static function Abs($p) {}

    /**
     * Returns the base 10 logarithm of a rational number.
     * @param \Rationals\Rational $p
     * @return float
     */
    public static function Log10($p) {}

    /**
     * Returns the natural (base e) logarithm of a rational number.
     * @param \Rationals\Rational $p
     * @return float
     */
    public static function Log($p) {}

    /**
     * Root of the rational number as double.
     * @param \Rationals\Rational $number
     * @param float $radix
     * @return float
     */
    public static function Root($number, $radix) {}

    /**
     * Root of the rational number to the given integer radix (experimental).
     * @param \Rationals\Rational $number
     * @param int $radix
     * @return \Rationals\Rational
     */
    public static function RationalRoot($number, $radix) {}

    /**
     * Converts the string representation of a number to its rational number equivalent. Accepts either "3/4" format, or "4 1/2" format.
     * @param string $value
     * @return \Rationals\Rational
     */
    public static function Parse($value) {}

    /**
     * Converts the string representation of a decimal number to its rational number equivalent. Accepts the decimal format "1.123456", might be approximated to a "nicer" rational number if tolerance is given.
     * @param string $value
     * @param float $tolerance
     * @return \Rationals\Rational
     */
    public static function ParseDecimal($value, $tolerance = null) {}

}
