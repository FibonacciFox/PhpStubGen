<?php
declare(strict_types=1);

namespace Avalonia;

/**
 * Stub generated from .NET type Avalonia.Vector3D
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class Vector3D extends \System\ValueType
{
    /**
     * @var float
     */
    public $X;

    /**
     * @var float
     */
    public $Y;

    /**
     * @var float
     */
    public $Z;

    /**
     * @var float
     * Length of the vector.
     */
    public $Length;

    /**
     * @method \Avalonia\Vector3D Multiply(\Avalonia\Vector3D $left, float $right)
     * @method \Avalonia\Vector3D Divide(\Avalonia\Vector3D $left, float $right)
     * @method bool Equals(\Avalonia\Vector3D $other)
     */
    /**
     * Parses a  string.
     * @param string $s The string.
     * @return \Avalonia\Vector3D The .
     */
    public static function Parse($s) {}

    /**
     * Calculates the dot product of two vectors.
     * @param \Avalonia\Vector3D $vector1
     * @param \Avalonia\Vector3D $vector2
     * @return float
     */
    public static function Dot($vector1, $vector2) {}

    /**
     * Adds the second to the first vector
     * @param \Avalonia\Vector3D $left
     * @param \Avalonia\Vector3D $right
     * @return \Avalonia\Vector3D
     */
    public static function Add($left, $right) {}

    /**
     * Subtracts the second from the first vector
     * @param \Avalonia\Vector3D $left
     * @param \Avalonia\Vector3D $right
     * @return \Avalonia\Vector3D
     */
    public static function Substract($left, $right) {}

    /**
     * Multiplies the first vector by the second.
     * @param \Avalonia\Vector3D $left
     * @param \Avalonia\Vector3D $right
     * @return \Avalonia\Vector3D
     */
    public static function Multiply($left, $right) {}

    /**
     * Divides the first vector by the second.
     * @param \Avalonia\Vector3D $left
     * @param \Avalonia\Vector3D $right
     * @return \Avalonia\Vector3D
     */
    public static function Divide($left, $right) {}

    /**
     * Returns a vector whose elements are the absolute values of each of the specified vector's elements.
     * @return \Avalonia\Vector3D
     */
    public function Abs() {}

    /**
     * Restricts a vector between a minimum and a maximum value.
     * @param \Avalonia\Vector3D $value
     * @param \Avalonia\Vector3D $min
     * @param \Avalonia\Vector3D $max
     * @return \Avalonia\Vector3D
     */
    public static function Clamp($value, $min, $max) {}

    /**
     * Returns a vector whose elements are the maximum of each of the pairs of elements in two specified vectors
     * @param \Avalonia\Vector3D $left
     * @param \Avalonia\Vector3D $right
     * @return \Avalonia\Vector3D
     */
    public static function Max($left, $right) {}

    /**
     * Returns a vector whose elements are the minimum of each of the pairs of elements in two specified vectors
     * @param \Avalonia\Vector3D $left
     * @param \Avalonia\Vector3D $right
     * @return \Avalonia\Vector3D
     */
    public static function Min($left, $right) {}

    /**
     * Returns a normalized version of this vector.
     * @param \Avalonia\Vector3D $value
     * @return \Avalonia\Vector3D
     */
    public static function Normalize($value) {}

    /**
     * Computes the squared Euclidean distance between the two given points.
     * @param \Avalonia\Vector3D $value1
     * @param \Avalonia\Vector3D $value2
     * @return float
     */
    public static function DistanceSquared($value1, $value2) {}

    /**
     * Computes the Euclidean distance between the two given points.
     * @param \Avalonia\Vector3D $value1
     * @param \Avalonia\Vector3D $value2
     * @return float
     */
    public static function Distance($value1, $value2) {}

    /**
     * @return string
     */
    public function ToString() {}

    /**
     * @return int
     */
    public function GetHashCode() {}

    /**
     * @param \System\Object $obj
     * @return bool
     */
    public function Equals($obj) {}

}
