<?php
declare(strict_types=1);

namespace Avalonia;

/**
 * Stub generated from .NET type Avalonia.Thickness
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Describes the thickness of a frame around a rectangle.
 */
class Thickness extends \System\ValueType
{
    /**
     * @var float
     * Gets the thickness on the left.
     */
    public $Left;

    /**
     * @var float
     * Gets the thickness on the top.
     */
    public $Top;

    /**
     * @var float
     * Gets the thickness on the right.
     */
    public $Right;

    /**
     * @var float
     * Gets the thickness on the bottom.
     */
    public $Bottom;

    /**
     * @var bool
     * Gets a value indicating whether all sides are equal.
     */
    public $IsUniform;

    /**
     * @method bool Equals(\System\Object $obj)
     */
    /**
     * Parses a  string.
     * @param string $s The string.
     * @return \Avalonia\Thickness The .
     */
    public static function Parse($s) {}

    /**
     * Returns a boolean indicating whether the thickness is equal to the other given point.
     * @param \Avalonia\Thickness $other The other thickness to test equality against.
     * @return bool True if this thickness is equal to other; False otherwise.
     */
    public function Equals($other) {}

    /**
     * Returns a hash code for a .
     * @return int The hash code.
     */
    public function GetHashCode() {}

    /**
     * Returns the string representation of the thickness.
     * @return string The string representation of the thickness.
     */
    public function ToString() {}

}
