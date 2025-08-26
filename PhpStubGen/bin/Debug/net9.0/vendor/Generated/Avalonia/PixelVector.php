<?php
declare(strict_types=1);

namespace Avalonia;

/**
 * Stub generated from .NET type Avalonia.PixelVector
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines a vector.
 */
class PixelVector extends \System\ValueType
{
    /**
     * @var int
     * Gets the X vector.
     */
    public $X;

    /**
     * @var int
     * Gets the Y vector.
     */
    public $Y;

    /**
     * @var float
     * Length of the vector
     */
    public $Length;

    /**
     * @method bool Equals(\System\Object $obj)
     */
    /**
     * Check if two vectors are equal (bitwise).
     * @param \Avalonia\PixelVector $other
     * @return bool
     */
    public function Equals($other) {}

    /**
     * Check if two vectors are nearly equal (numerically).
     * @param \Avalonia\PixelVector $other The other vector.
     * @return bool True if vectors are nearly equal.
     */
    public function NearlyEquals($other) {}

    /**
     * @return int
     */
    public function GetHashCode() {}

    /**
     * Returns the string representation of the point.
     * @return string The string representation of the point.
     */
    public function ToString() {}

    /**
     * Returns a new vector with the specified X coordinate.
     * @param int $x The X coordinate.
     * @return \Avalonia\PixelVector The new vector.
     */
    public function WithX($x) {}

    /**
     * Returns a new vector with the specified Y coordinate.
     * @param int $y The Y coordinate.
     * @return \Avalonia\PixelVector The new vector.
     */
    public function WithY($y) {}

}
