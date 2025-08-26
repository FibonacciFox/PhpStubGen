<?php
declare(strict_types=1);

namespace Pchp\Library;

/**
 * Stub generated from .NET type Pchp.Library.PhpMath
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Implements PHP mathematical functions and constants.
 */
abstract class PhpMath
{
    /**
     * @method void srand(int $seed)
     * @method int rand(int $min, int $max)
     * @method int mt_rand(int $min, int $max)
     * @method void mt_srand(int $seed)
     * @method void mt_srand(int $seed, \Pchp\Library\PhpMath\MtMode $mode)
     * @method float log(float $number, float $base)
     * @method float round(float $number, int $precision)
     * @method float round(float $number, int $precision, \Pchp\Library\PhpMath\RoundMode $mode)
     * @method float abs(float $number)
     * @method \Pchp\Core\PhpNumber abs(int $number)
     * @method int max(int $a, int $b)
     * @method \Pchp\Core\PhpValue max(array $args)
     * @method int min(int $a, int $b)
     * @method \Pchp\Core\PhpValue min(array $args)
     */
    /**
     * Seed the random number generator. No return value.
     * @return void
     */
    public static function srand() {}

    /**
     * Show largest possible random value.
     * @return int The largest possible random value returned by rand().
     */
    public static function getrandmax() {}

    /**
     * Generate a random integer.
     * @return int A pseudo random value between 0 and getrandmax(), inclusive.
     */
    public static function rand() {}

    /**
     * Generate a unique ID.
     * @param string $prefix Use the specified prefix.
     * @param bool $more_entropy Use LCG to generate a random postfix.
     * @return string A pseudo-random string composed from the given prefix, current time and a random postfix.
     */
    public static function uniqid($prefix = null, $more_entropy = null) {}

    /**
     * Generates a pseudo-random number using linear congruential generator in the range of (0,1).
     * @return float
     */
    public static function lcg_value() {}

    /**
     * Generates cryptographically secure pseudo-random integers.
     * @param int $min The lowest value to be returned, which must be  or higher.
     * @param int $max The highest value to be returned, which must be less than or equal to .
     * @return int Returns a cryptographically secure random integer in the range  to , inclusive.
     */
    public static function random_int($min, $max) {}

    /**
     * Generates cryptographically secure pseudo-random bytes.
     * @param int $length
     * @return \Pchp\Core\PhpString
     */
    public static function random_bytes($length) {}

    /**
     * @return int
     */
    public static function mt_getrandmax() {}

    /**
     * @return int
     */
    public static function mt_rand() {}

    /**
     * Seed the better random number generator. No return value.
     * @return void
     */
    public static function mt_srand() {}

    /**
     * @param float $val
     * @return bool
     */
    public static function is_nan($val) {}

    /**
     * @param float $val
     * @return bool
     */
    public static function is_finite($val) {}

    /**
     * @param float $val
     * @return bool
     */
    public static function is_infinite($val) {}

    /**
     * Converts the lowest 32 bits of the given number to a binary string.
     * @param float $number
     * @return string
     */
    public static function decbin($number) {}

    /**
     * Returns the decimal equivalent of the binary number represented by the binary_string argument. bindec() converts a binary number to an integer or, if needed for size reasons, double.
     * @param string $binary_number The binary string to convert.
     * @return \Pchp\Core\PhpNumber The decimal value of .
     */
    public static function bindec($binary_number) {}

    /**
     * Returns a string containing an octal representation of the given number argument.
     * @param int $decimal_number Decimal value to convert.
     * @return string Octal string representation of .
     */
    public static function decoct($decimal_number) {}

    /**
     * Returns the decimal equivalent of the octal number represented by the  argument.
     * @param string $octal_number The octal string to convert.
     * @return \Pchp\Core\PhpNumber The decimal representation of .
     */
    public static function octdec($octal_number) {}

    /**
     * Returns a string containing a hexadecimal representation of the given number argument.
     * @param int $decimal_number Decimal value to convert.
     * @return string Hexadecimal string representation of .
     */
    public static function dechex($decimal_number) {}

    /**
     * Hexadecimal to decimal. Returns the decimal equivalent of the hexadecimal number represented by the hex_string argument. hexdec() converts a hexadecimal string to a decimal number. hexdec() will ignore any non-hexadecimal characters it encounters.
     * @param string $hexadecimal_number The hexadecimal string to convert.
     * @return \Pchp\Core\PhpNumber The decimal representation of .
     */
    public static function hexdec($hexadecimal_number) {}

    /**
     * Convert a number between arbitrary bases. Returns a string containing number represented in base tobase. The base in which number is given is specified in . Both  and  have to be between 2 and 36, inclusive. Digits in numbers with a base higher than 10 will be represented with the letters a-z, with a meaning 10, b meaning 11 and z meaning 35.
     * @param string $number The number to convert
     * @param int $fromBase The base  is in.
     * @param int $toBase The base to convert  to
     * @return string converted to base .
     */
    public static function base_convert($number, $fromBase, $toBase) {}

    /**
     * Degrees to radians.
     * @param float $number
     * @return float
     */
    public static function deg2rad($number) {}

    /**
     * Radians to degrees.
     * @param float $number
     * @return float
     */
    public static function rad2deg($number) {}

    /**
     * Returns an approximation of pi.
     * @return float The value of pi as double.
     */
    public static function pi() {}

    /**
     * Returns the arc cosine of arg in radians. acos() is the complementary function of cos(), which means that ==cos(acos()) for every value of a that is within acos()' range.
     * @param float $number The argument to process.
     * @return float The arc cosine of  in radians.
     */
    public static function acos($number) {}

    /**
     * Returns the arc sine of arg in radians. asin() is the complementary function of sin(), which means that ==sin(asin()) for every value of a that is within asin()'s range.
     * @param float $number The argument to process.
     * @return float The arc sine of  in radians.
     */
    public static function asin($number) {}

    /**
     * @param float $number
     * @return float
     */
    public static function atan($number) {}

    /**
     * @param float $y
     * @param float $x
     * @return float
     */
    public static function atan2($y, $x) {}

    /**
     * @param float $number
     * @return float
     */
    public static function cos($number) {}

    /**
     * @param float $number
     * @return float
     */
    public static function sin($number) {}

    /**
     * @param float $number
     * @return float
     */
    public static function tan($number) {}

    /**
     * @param float $number
     * @return float
     */
    public static function cosh($number) {}

    /**
     * @param float $number
     * @return float
     */
    public static function sinh($number) {}

    /**
     * @param float $number
     * @return float
     */
    public static function tanh($number) {}

    /**
     * @param float $number
     * @return float
     */
    public static function acosh($number) {}

    /**
     * @param float $number
     * @return float
     */
    public static function asinh($number) {}

    /**
     * @param float $number
     * @return float
     */
    public static function atanh($number) {}

    /**
     * Returns e raised to the power of .
     * @param float $number
     * @return float
     */
    public static function exp($number) {}

    /**
     * expm1() returns the equivalent to 'exp(arg) - 1' computed in a way that is accurate even if the value of arg is near zero, a case where 'exp (arg) - 1' would be inaccurate due to subtraction of two numbers that are nearly equal.
     * @param float $number The argument to process
     * @return float
     */
    public static function expm1($number) {}

    /**
     * Returns the base-10 logarithm of .
     * @param float $number
     * @return float
     */
    public static function log10($number) {}

    /**
     * @param float $number
     * @return float
     */
    public static function log($number) {}

    /**
     * log1p() returns log(1 + number) computed in a way that is accurate even when the value of number is close to zero. log()  might only return log(1) in this case due to lack of precision.
     * @param float $number The argument to process
     * @return float
     */
    public static function log1p($number) {}

    /**
     * Returns  raised to the power of .
     * @param \Pchp\Core\PhpNumber $base
     * @param \Pchp\Core\PhpNumber $exponent
     * @return \Pchp\Core\PhpNumber
     */
    public static function pow($base, $exponent) {}

    /**
     * @param float $number
     * @return float
     */
    public static function sqrt($number) {}

    /**
     * @param float $num1
     * @param float $num2
     * @return float
     */
    public static function hypot($num1, $num2) {}

    /**
     * Returns the next highest integer value by rounding up  if necessary.
     * @param float $number The value to round.
     * @return float rounded up to the next highest integer. The return value of ceil() is still of type double as the value range of double is usually bigger than that of integer.
     */
    public static function ceil($number) {}

    /**
     * Returns the next lowest integer value by rounding down  if necessary.
     * @param float $number The numeric value to round.
     * @return float rounded to the next lowest integer. The return value of floor() is still of type double because the value range of double is usually bigger than that of integer.
     */
    public static function floor($number) {}

    /**
     * Rounds a float.
     * @param float $number The value to round.
     * @return float The rounded value.
     */
    public static function round($number) {}

    /**
     * Returns the absolute value of .
     * @param \Pchp\Core\PhpNumber $number The numeric value to process.
     * @return \Pchp\Core\PhpNumber
     */
    public static function abs($number) {}

    /**
     * Returns the floating point remainder (modulo) of the division of the arguments.
     * @param float $x The dividend.
     * @param float $y The divisor.
     * @return float The floating point remainder of /.
     */
    public static function fmod($x, $y) {}

    /**
     * Find highest value.
     * @param \Pchp\Core\PhpArray $values
     * @return \Pchp\Core\PhpValue
     */
    public static function max($values) {}

    /**
     * Find lowest value.
     * @param \Pchp\Core\PhpArray $values
     * @return \Pchp\Core\PhpValue
     */
    public static function min($values) {}

    /**
     * Returns the integer quotient of the  of dividend by .
     * @param int $dividend Number to be divided.
     * @param int $divisor Number which divides the .
     * @return int
     */
    public static function intdiv($dividend, $divisor) {}

    /**
     * Perform floating-point division of  /  with IEEE-754 semantics for division by zero.
     * @param float $dividend
     * @param float $divisor
     * @return float
     */
    public static function fdiv($dividend, $divisor) {}

}
