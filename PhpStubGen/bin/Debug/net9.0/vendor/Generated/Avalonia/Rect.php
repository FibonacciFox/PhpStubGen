<?php
declare(strict_types=1);

namespace Avalonia;

/**
 * Stub generated from .NET type Avalonia.Rect
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines a rectangle.
 */
class Rect extends \System\ValueType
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
     * @var float
     * Gets the width.
     */
    public $Width;

    /**
     * @var float
     * Gets the height.
     */
    public $Height;

    /**
     * @var \Avalonia\Point
     * Gets the position of the rectangle.
     */
    public $Position;

    /**
     * @var \Avalonia\Size
     * Gets the size of the rectangle.
     */
    public $Size;

    /**
     * @var float
     * Gets the right position of the rectangle.
     */
    public $Right;

    /**
     * @var float
     * Gets the bottom position of the rectangle.
     */
    public $Bottom;

    /**
     * @var float
     * Gets the left position.
     */
    public $Left;

    /**
     * @var float
     * Gets the top position.
     */
    public $Top;

    /**
     * @var \Avalonia\Point
     * Gets the top left point of the rectangle.
     */
    public $TopLeft;

    /**
     * @var \Avalonia\Point
     * Gets the top right point of the rectangle.
     */
    public $TopRight;

    /**
     * @var \Avalonia\Point
     * Gets the bottom left point of the rectangle.
     */
    public $BottomLeft;

    /**
     * @var \Avalonia\Point
     * Gets the bottom right point of the rectangle.
     */
    public $BottomRight;

    /**
     * @var \Avalonia\Point
     * Gets the center point of the rectangle.
     */
    public $Center;

    /**
     * @method bool Contains(\Avalonia\Rect $r)
     * @method \Avalonia\Rect Inflate(\Avalonia\Thickness $thickness)
     * @method \Avalonia\Rect Deflate(\Avalonia\Thickness $thickness)
     * @method bool Equals(\System\Object $obj)
     */
    /**
     * Determines whether a point is in the bounds of the rectangle.
     * @param \Avalonia\Point $p The point.
     * @return bool true if the point is in the bounds of the rectangle; otherwise false.
     */
    public function Contains($p) {}

    /**
     * Determines whether a point is in the bounds of the rectangle, exclusive of the rectangle's bottom/right edge.
     * @param \Avalonia\Point $p The point.
     * @return bool true if the point is in the bounds of the rectangle; otherwise false.
     */
    public function ContainsExclusive($p) {}

    /**
     * Centers another rectangle in this rectangle.
     * @param \Avalonia\Rect $rect The rectangle to center.
     * @return \Avalonia\Rect The centered rectangle.
     */
    public function CenterRect($rect) {}

    /**
     * Inflates the rectangle.
     * @param float $thickness The thickness to be subtracted for each side of the rectangle.
     * @return \Avalonia\Rect The inflated rectangle.
     */
    public function Inflate($thickness) {}

    /**
     * Deflates the rectangle.
     * @param float $thickness The thickness to be subtracted for each side of the rectangle.
     * @return \Avalonia\Rect The deflated rectangle.
     */
    public function Deflate($thickness) {}

    /**
     * Returns a boolean indicating whether the rect is equal to the other given rect.
     * @param \Avalonia\Rect $other The other rect to test equality against.
     * @return bool True if this rect is equal to other; False otherwise.
     */
    public function Equals($other) {}

    /**
     * Returns the hash code for this instance.
     * @return int The hash code.
     */
    public function GetHashCode() {}

    /**
     * Gets the intersection of two rectangles.
     * @param \Avalonia\Rect $rect The other rectangle.
     * @return \Avalonia\Rect The intersection.
     */
    public function Intersect($rect) {}

    /**
     * Determines whether a rectangle intersects with this rectangle.
     * @param \Avalonia\Rect $rect The other rectangle.
     * @return bool True if the specified rectangle intersects with this one; otherwise false.
     */
    public function Intersects($rect) {}

    /**
     * Returns the axis-aligned bounding box of a transformed rectangle.
     * @param \Avalonia\Matrix $matrix The transform.
     * @return \Avalonia\Rect The bounding box
     */
    public function TransformToAABB($matrix) {}

    /**
     * Translates the rectangle by an offset.
     * @param \Avalonia\Vector $offset The offset.
     * @return \Avalonia\Rect The translated rectangle.
     */
    public function Translate($offset) {}

    /**
     * Normalizes the rectangle so both the  and  are positive, without changing the location of the rectangle
     * @return \Avalonia\Rect Normalized Rect
     */
    public function Normalize() {}

    /**
     * Gets the union of two rectangles.
     * @param \Avalonia\Rect $rect The other rectangle.
     * @return \Avalonia\Rect The union.
     */
    public function Union($rect) {}

    /**
     * Returns a new  with the specified X position.
     * @param float $x The x position.
     * @return \Avalonia\Rect The new .
     */
    public function WithX($x) {}

    /**
     * Returns a new  with the specified Y position.
     * @param float $y The y position.
     * @return \Avalonia\Rect The new .
     */
    public function WithY($y) {}

    /**
     * Returns a new  with the specified width.
     * @param float $width The width.
     * @return \Avalonia\Rect The new .
     */
    public function WithWidth($width) {}

    /**
     * Returns a new  with the specified height.
     * @param float $height The height.
     * @return \Avalonia\Rect The new .
     */
    public function WithHeight($height) {}

    /**
     * Returns the string representation of the rectangle.
     * @return string The string representation of the rectangle.
     */
    public function ToString() {}

    /**
     * Parses a  string.
     * @param string $s The string.
     * @return \Avalonia\Rect The parsed .
     */
    public static function Parse($s) {}

}
