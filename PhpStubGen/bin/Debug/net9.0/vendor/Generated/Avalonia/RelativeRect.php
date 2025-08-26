<?php
declare(strict_types=1);

namespace Avalonia;

/**
 * Stub generated from .NET type Avalonia.RelativeRect
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines a rectangle that may be defined relative to a containing element.
 */
class RelativeRect extends \System\ValueType
{
    /**
     * @var \Avalonia\RelativeUnit
     * Gets the unit of the rectangle.
     */
    public $Unit;

    /**
     * @var \Avalonia\Rect
     * Gets the rectangle.
     */
    public $Rect;

    /**
     * @method bool Equals(\Avalonia\RelativeRect $p)
     * @method \Avalonia\Rect ToPixels(\Avalonia\Rect $boundingBox)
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
     * @return \Avalonia\Rect The origin point in pixels.
     */
    public function ToPixels($size) {}

    /**
     * Parses a  string.
     * @param string $s The string.
     * @return \Avalonia\RelativeRect The parsed .
     */
    public static function Parse($s) {}

}
