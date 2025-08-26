<?php
declare(strict_types=1);

namespace Avalonia\Utilities;

/**
 * Stub generated from .NET type Avalonia.Utilities.MathUtilities
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides math utilities not provided in System.Math.
 */
abstract class MathUtilities
{
    /**
     * @method bool AreClose(float $value1, float $value2, float $eps)
     * @method bool AreClose(float $value1, float $value2)
     * @method bool LessThan(float $value1, float $value2)
     * @method bool GreaterThan(float $value1, float $value2)
     * @method bool LessThanOrClose(float $value1, float $value2)
     * @method bool GreaterThanOrClose(float $value1, float $value2)
     * @method bool IsOne(float $value)
     * @method bool IsZero(float $value)
     * @method float Clamp(float $val, float $min, float $max)
     * @method float Clamp(float $value, float $min, float $max)
     * @method int Clamp(int $val, int $min, int $max)
     */
    /**
     * AreClose - Returns whether or not two doubles are "close".  That is, whether or not they are within epsilon of each other.
     * @param float $value1 The first double to compare.
     * @param float $value2 The second double to compare.
     * @return bool
     */
    public static function AreClose($value1, $value2) {}

    /**
     * LessThan - Returns whether or not the first double is less than the second double. That is, whether or not the first is strictly less than *and* not within epsilon of the other number.
     * @param float $value1 The first double to compare.
     * @param float $value2 The second double to compare.
     * @return bool
     */
    public static function LessThan($value1, $value2) {}

    /**
     * GreaterThan - Returns whether or not the first double is greater than the second double. That is, whether or not the first is strictly greater than *and* not within epsilon of the other number.
     * @param float $value1 The first double to compare.
     * @param float $value2 The second double to compare.
     * @return bool
     */
    public static function GreaterThan($value1, $value2) {}

    /**
     * LessThanOrClose - Returns whether or not the first double is less than or close to the second double.  That is, whether or not the first is strictly less than or within epsilon of the other number.
     * @param float $value1 The first double to compare.
     * @param float $value2 The second double to compare.
     * @return bool
     */
    public static function LessThanOrClose($value1, $value2) {}

    /**
     * GreaterThanOrClose - Returns whether or not the first double is greater than or close to the second double.  That is, whether or not the first is strictly greater than or within epsilon of the other number.
     * @param float $value1 The first double to compare.
     * @param float $value2 The second double to compare.
     * @return bool
     */
    public static function GreaterThanOrClose($value1, $value2) {}

    /**
     * IsOne - Returns whether or not the double is "close" to 1.  Same as AreClose(double, 1), but this is faster.
     * @param float $value The double to compare to 1.
     * @return bool
     */
    public static function IsOne($value) {}

    /**
     * IsZero - Returns whether or not the double is "close" to 0.  Same as AreClose(double, 0), but this is faster.
     * @param float $value The double to compare to 0.
     * @return bool
     */
    public static function IsZero($value) {}

    /**
     * Clamps a value between a minimum and maximum value.
     * @param float $val The value.
     * @param float $min The minimum value.
     * @param float $max The maximum value.
     * @return float The clamped value.
     */
    public static function Clamp($val, $min, $max) {}

    /**
     * Converts an angle in degrees to radians.
     * @param float $angle The angle in degrees.
     * @return float The angle in radians.
     */
    public static function Deg2Rad($angle) {}

    /**
     * Converts an angle in gradians to radians.
     * @param float $angle The angle in gradians.
     * @return float The angle in radians.
     */
    public static function Grad2Rad($angle) {}

    /**
     * Converts an angle in turns to radians.
     * @param float $angle The angle in turns.
     * @return float The angle in radians.
     */
    public static function Turn2Rad($angle) {}

    /**
     * Calculates the point of an angle on an ellipse.
     * @param \Avalonia\Point $centre The centre point of the ellipse.
     * @param float $radiusX The x radius of the ellipse.
     * @param float $radiusY The y radius of the ellipse.
     * @param float $angle The angle in radians.
     * @return \Avalonia\Point A point on the ellipse.
     */
    public static function GetEllipsePoint($centre, $radiusX, $radiusY, $angle) {}

}
