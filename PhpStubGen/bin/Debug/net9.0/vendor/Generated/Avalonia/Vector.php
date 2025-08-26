<?php
declare(strict_types=1);

namespace Avalonia;

/**
 * Stub generated from .NET type Avalonia.Vector
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines a vector.
 */
class Vector extends \System\ValueType
{
    /**
     * @var float
     * Gets the X component.
     */
    public $X;

    /**
     * @var float
     * Gets the Y component.
     */
    public $Y;

    /**
     * @var float
     * Length of the vector.
     */
    public $Length;

    /**
     * @var float
     * Squared Length of the vector.
     */
    public $SquaredLength;

    /**
     * @var \Avalonia\Vector
     * Returns the vector (0.0, 0.0).
     */
    public static $Zero;

    /**
     * @var \Avalonia\Vector
     * Returns the vector (1.0, 1.0).
     */
    public static $One;

    /**
     * @var \Avalonia\Vector
     * Returns the vector (1.0, 0.0).
     */
    public static $UnitX;

    /**
     * @var \Avalonia\Vector
     * Returns the vector (0.0, 1.0).
     */
    public static $UnitY;

    /**
     * @method bool Equals(\System\Object $obj)
     * @method \Avalonia\Vector Normalize(\Avalonia\Vector $vector)
     * @method \Avalonia\Vector Negate(\Avalonia\Vector $vector)
     * @method \Avalonia\Vector Divide(\Avalonia\Vector $vector, float $scalar)
     * @method \Avalonia\Vector Multiply(\Avalonia\Vector $vector, float $scalar)
     */
    /**
     * Parses a  string.
     * @param string $s The string.
     * @return \Avalonia\Vector The .
     */
    public static function Parse($s) {}

    /**
     * Check if two vectors are equal (bitwise).
     * @param \Avalonia\Vector $other
     * @return bool
     */
    public function Equals($other) {}

    /**
     * Check if two vectors are nearly equal (numerically).
     * @param \Avalonia\Vector $other The other vector.
     * @return bool True if vectors are nearly equal.
     */
    public function NearlyEquals($other) {}

    /**
     * @return int
     */
    public function GetHashCode() {}

    /**
     * Returns the string representation of the vector.
     * @return string The string representation of the vector.
     */
    public function ToString() {}

    /**
     * Returns a new vector with the specified X component.
     * @param float $x The X component.
     * @return \Avalonia\Vector The new vector.
     */
    public function WithX($x) {}

    /**
     * Returns a new vector with the specified Y component.
     * @param float $y The Y component.
     * @return \Avalonia\Vector The new vector.
     */
    public function WithY($y) {}

    /**
     * Returns a normalized version of this vector.
     * @return \Avalonia\Vector The normalized vector.
     */
    public function Normalize() {}

    /**
     * Returns a negated version of this vector.
     * @return \Avalonia\Vector The negated vector.
     */
    public function Negate() {}

    /**
     * Returns the dot product of two vectors.
     * @param \Avalonia\Vector $a The first vector.
     * @param \Avalonia\Vector $b The second vector.
     * @return float The dot product.
     */
    public static function Dot($a, $b) {}

    /**
     * Returns the cross product of two vectors.
     * @param \Avalonia\Vector $a The first vector.
     * @param \Avalonia\Vector $b The second vector.
     * @return float The cross product.
     */
    public static function Cross($a, $b) {}

    /**
     * Divides the first vector by the second.
     * @param \Avalonia\Vector $a The first vector.
     * @param \Avalonia\Vector $b The second vector.
     * @return \Avalonia\Vector The scaled vector.
     */
    public static function Divide($a, $b) {}

    /**
     * Multiplies the first vector by the second.
     * @param \Avalonia\Vector $a The first vector.
     * @param \Avalonia\Vector $b The second vector.
     * @return \Avalonia\Vector The scaled vector.
     */
    public static function Multiply($a, $b) {}

    /**
     * Adds the second to the first vector
     * @param \Avalonia\Vector $a The first vector.
     * @param \Avalonia\Vector $b The second vector.
     * @return \Avalonia\Vector The summed vector.
     */
    public static function Add($a, $b) {}

    /**
     * Subtracts the second from the first vector
     * @param \Avalonia\Vector $a The first vector.
     * @param \Avalonia\Vector $b The second vector.
     * @return \Avalonia\Vector The difference vector.
     */
    public static function Subtract($a, $b) {}

    /**
     * Returns a vector whose elements are the absolute values of each of the specified vector's elements.
     * @return \Avalonia\Vector
     */
    public function Abs() {}

    /**
     * Restricts a vector between a minimum and a maximum value.
     * @param \Avalonia\Vector $value
     * @param \Avalonia\Vector $min
     * @param \Avalonia\Vector $max
     * @return \Avalonia\Vector
     */
    public static function Clamp($value, $min, $max) {}

    /**
     * Returns a vector whose elements are the maximum of each of the pairs of elements in two specified vectors
     * @param \Avalonia\Vector $left
     * @param \Avalonia\Vector $right
     * @return \Avalonia\Vector
     */
    public static function Max($left, $right) {}

    /**
     * Returns a vector whose elements are the minimum of each of the pairs of elements in two specified vectors
     * @param \Avalonia\Vector $left
     * @param \Avalonia\Vector $right
     * @return \Avalonia\Vector
     */
    public static function Min($left, $right) {}

    /**
     * Computes the Euclidean distance between the two given points.
     * @param \Avalonia\Vector $value1 The first point.
     * @param \Avalonia\Vector $value2 The second point.
     * @return float The Euclidean distance.
     */
    public static function Distance($value1, $value2) {}

    /**
     * Returns the Euclidean distance squared between two specified points
     * @param \Avalonia\Vector $value1 The first point.
     * @param \Avalonia\Vector $value2 The second point.
     * @return float The Euclidean distance squared.
     */
    public static function DistanceSquared($value1, $value2) {}

}
