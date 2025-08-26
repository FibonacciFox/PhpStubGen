<?php
declare(strict_types=1);

namespace Avalonia;

/**
 * Stub generated from .NET type Avalonia.RelativePoint
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines a point that may be defined relative to a containing element.
 */
class RelativePoint extends \System\ValueType
{
    /**
     * @var \Avalonia\Point
     * Gets the point.
     */
    public $Point;

    /**
     * @var \Avalonia\RelativeUnit
     * Gets the unit.
     */
    public $Unit;

    /**
     * @method bool Equals(\Avalonia\RelativePoint $p)
     * @method \Avalonia\Point ToPixels(\Avalonia\Rect $rect)
     */
    /**
     * Checks if the  equals another object.
     * @param \System\Object $obj The other object.
     * @return bool True if the objects are equal, otherwise false.
     */
    public function Equals($obj) {}

    /**
     * Gets a hashcode for a .
     * @return int A hash code.
     */
    public function GetHashCode() {}

    /**
     * Converts a  into pixels.
     * @param \Avalonia\Size $size The size of the visual.
     * @return \Avalonia\Point The origin point in pixels.
     */
    public function ToPixels($size) {}

    /**
     * Parses a  string.
     * @param string $s The string.
     * @return \Avalonia\RelativePoint The parsed .
     */
    public static function Parse($s) {}

    /**
     * Returns a String representing this RelativePoint instance.
     * @return string The string representation.
     */
    public function ToString() {}

}
