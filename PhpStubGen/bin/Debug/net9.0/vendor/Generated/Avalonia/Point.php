<?php
declare(strict_types=1);

namespace Avalonia;

/**
 * Stub generated from .NET type Avalonia.Point
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines a point.
 */
class Point extends \System\ValueType
{
    /**
     * @var float
     * Gets the X position.
     */
    public $X;

    /**
     * @var float
     * Gets the Y position.
     */
    public $Y;

    /**
     * @method bool Equals(\System\Object $obj)
     */
    /**
     * Computes the Euclidean distance between the two given points.
     * @param \Avalonia\Point $value1 The first point.
     * @param \Avalonia\Point $value2 The second point.
     * @return float The Euclidean distance.
     */
    public static function Distance($value1, $value2) {}

    /**
     * Parses a  string.
     * @param string $s The string.
     * @return \Avalonia\Point The .
     */
    public static function Parse($s) {}

    /**
     * Returns a boolean indicating whether the point is equal to the other given point (bitwise).
     * @param \Avalonia\Point $other The other point to test equality against.
     * @return bool True if this point is equal to other; False otherwise.
     */
    public function Equals($other) {}

    /**
     * Returns a boolean indicating whether the point is equal to the other given point (numerically).
     * @param \Avalonia\Point $other The other point to test equality against.
     * @return bool True if this point is equal to other; False otherwise.
     */
    public function NearlyEquals($other) {}

    /**
     * Returns a hash code for a .
     * @return int The hash code.
     */
    public function GetHashCode() {}

    /**
     * Returns the string representation of the point.
     * @return string The string representation of the point.
     */
    public function ToString() {}

    /**
     * Transforms the point by a matrix.
     * @param \Avalonia\Matrix $transform The transform.
     * @return \Avalonia\Point The transformed point.
     */
    public function Transform($transform) {}

    /**
     * Returns a new point with the specified X coordinate.
     * @param float $x The X coordinate.
     * @return \Avalonia\Point The new point.
     */
    public function WithX($x) {}

    /**
     * Returns a new point with the specified Y coordinate.
     * @param float $y The Y coordinate.
     * @return \Avalonia\Point The new point.
     */
    public function WithY($y) {}

}
