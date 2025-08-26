<?php
declare(strict_types=1);

namespace Avalonia;

/**
 * Stub generated from .NET type Avalonia.PixelRect
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a rectangle in device pixels.
 */
class PixelRect extends \System\ValueType
{
    /**
     * @var int
     * Gets the X position.
     */
    public $X;

    /**
     * @var int
     * Gets the Y position.
     */
    public $Y;

    /**
     * @var int
     * Gets the width.
     */
    public $Width;

    /**
     * @var int
     * Gets the height.
     */
    public $Height;

    /**
     * @var \Avalonia\PixelPoint
     * Gets the position of the rectangle.
     */
    public $Position;

    /**
     * @var \Avalonia\PixelSize
     * Gets the size of the rectangle.
     */
    public $Size;

    /**
     * @var int
     * Gets the right position of the rectangle.
     */
    public $Right;

    /**
     * @var int
     * Gets the bottom position of the rectangle.
     */
    public $Bottom;

    /**
     * @var \Avalonia\PixelPoint
     * Gets the top left point of the rectangle.
     */
    public $TopLeft;

    /**
     * @var \Avalonia\PixelPoint
     * Gets the top right point of the rectangle.
     */
    public $TopRight;

    /**
     * @var \Avalonia\PixelPoint
     * Gets the bottom left point of the rectangle.
     */
    public $BottomLeft;

    /**
     * @var \Avalonia\PixelPoint
     * Gets the bottom right point of the rectangle.
     */
    public $BottomRight;

    /**
     * @var \Avalonia\PixelPoint
     * Gets the center point of the rectangle.
     */
    public $Center;

    /**
     * @method bool Contains(\Avalonia\PixelRect $r)
     * @method bool Equals(\System\Object $obj)
     * @method \Avalonia\Rect ToRect(\Avalonia\Vector $scale)
     * @method \Avalonia\Rect ToRectWithDpi(\Avalonia\Vector $dpi)
     * @method \Avalonia\PixelRect FromRect(\Avalonia\Rect $rect, \Avalonia\Vector $scale)
     * @method \Avalonia\PixelRect FromRectWithDpi(\Avalonia\Rect $rect, \Avalonia\Vector $dpi)
     */
    /**
     * Determines whether a point in the bounds of the rectangle.
     * @param \Avalonia\PixelPoint $p The point.
     * @return bool true if the point is in the bounds of the rectangle; otherwise false.
     */
    public function Contains($p) {}

    /**
     * Determines whether a point is in the bounds of the rectangle, exclusive of the rectangle's bottom/right edge.
     * @param \Avalonia\PixelPoint $p The point.
     * @return bool true if the point is in the bounds of the rectangle; otherwise false.
     */
    public function ContainsExclusive($p) {}

    /**
     * Centers another rectangle in this rectangle.
     * @param \Avalonia\PixelRect $rect The rectangle to center.
     * @return \Avalonia\PixelRect The centered rectangle.
     */
    public function CenterRect($rect) {}

    /**
     * Returns a boolean indicating whether the rect is equal to the other given rect.
     * @param \Avalonia\PixelRect $other The other rect to test equality against.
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
     * @param \Avalonia\PixelRect $rect The other rectangle.
     * @return \Avalonia\PixelRect The intersection.
     */
    public function Intersect($rect) {}

    /**
     * Determines whether a rectangle intersects with this rectangle.
     * @param \Avalonia\PixelRect $rect The other rectangle.
     * @return bool True if the specified rectangle intersects with this one; otherwise false.
     */
    public function Intersects($rect) {}

    /**
     * Translates the rectangle by an offset.
     * @param \Avalonia\PixelVector $offset The offset.
     * @return \Avalonia\PixelRect The translated rectangle.
     */
    public function Translate($offset) {}

    /**
     * Gets the union of two rectangles.
     * @param \Avalonia\PixelRect $rect The other rectangle.
     * @return \Avalonia\PixelRect The union.
     */
    public function Union($rect) {}

    /**
     * Returns a new  with the specified X position.
     * @param int $x The x position.
     * @return \Avalonia\PixelRect The new .
     */
    public function WithX($x) {}

    /**
     * Returns a new  with the specified Y position.
     * @param int $y The y position.
     * @return \Avalonia\PixelRect The new .
     */
    public function WithY($y) {}

    /**
     * Returns a new  with the specified width.
     * @param int $width The width.
     * @return \Avalonia\PixelRect The new .
     */
    public function WithWidth($width) {}

    /**
     * Returns a new  with the specified height.
     * @param int $height The height.
     * @return \Avalonia\PixelRect The new .
     */
    public function WithHeight($height) {}

    /**
     * Converts the  to a device-independent  using the specified scaling factor.
     * @param float $scale The scaling factor.
     * @return \Avalonia\Rect The device-independent rect.
     */
    public function ToRect($scale) {}

    /**
     * Converts the  to a device-independent  using the specified dots per inch (DPI).
     * @param float $dpi The dots per inch of the device.
     * @return \Avalonia\Rect The device-independent rect.
     */
    public function ToRectWithDpi($dpi) {}

    /**
     * Converts a  to device pixels using the specified scaling factor.
     * @param \Avalonia\Rect $rect The rect.
     * @param float $scale The scaling factor.
     * @return \Avalonia\PixelRect The device-independent rect.
     */
    public static function FromRect($rect, $scale) {}

    /**
     * Converts a  to device pixels using the specified dots per inch (DPI).
     * @param \Avalonia\Rect $rect The rect.
     * @param float $dpi The dots per inch of the device.
     * @return \Avalonia\PixelRect The device-independent point.
     */
    public static function FromRectWithDpi($rect, $dpi) {}

    /**
     * Returns the string representation of the rectangle.
     * @return string The string representation of the rectangle.
     */
    public function ToString() {}

    /**
     * Parses a  string.
     * @param string $s The string.
     * @return \Avalonia\PixelRect The parsed .
     */
    public static function Parse($s) {}

}
