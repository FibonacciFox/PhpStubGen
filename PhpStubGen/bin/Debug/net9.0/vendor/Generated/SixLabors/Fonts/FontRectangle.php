<?php
declare(strict_types=1);

namespace SixLabors\Fonts;

/**
 * Stub generated from .NET type SixLabors.Fonts.FontRectangle
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Stores a set of four single precision floating points that represent the location and size of a rectangle.
 */
class FontRectangle extends \System\ValueType
{
    /**
     * @var float
     * Gets the x-coordinate of this .
     */
    public $X;

    /**
     * @var float
     * Gets the y-coordinate of this .
     */
    public $Y;

    /**
     * @var float
     * Gets the width of this .
     */
    public $Width;

    /**
     * @var float
     * Gets the height of this .
     */
    public $Height;

    /**
     * @var \System\Numerics\Vector2
     * Gets the coordinates of the upper-left corner of the rectangular region represented by this .
     */
    public $Location;

    /**
     * @var \System\Numerics\Vector2
     * Gets the size of this .
     */
    public $Size;

    /**
     * @var bool
     * Gets a value indicating whether this  is empty.
     */
    public $IsEmpty;

    /**
     * @var float
     * Gets the y-coordinate of the top edge of this .
     */
    public $Top;

    /**
     * @var float
     * Gets the x-coordinate of the right edge of this .
     */
    public $Right;

    /**
     * @var float
     * Gets the y-coordinate of the bottom edge of this .
     */
    public $Bottom;

    /**
     * @var float
     * Gets the x-coordinate of the left edge of this .
     */
    public $Left;

    /**
     * @method \SixLabors\Fonts\FontRectangle Intersect(\SixLabors\Fonts\FontRectangle $a, \SixLabors\Fonts\FontRectangle $b)
     * @method \SixLabors\Fonts\FontRectangle Inflate(\SixLabors\Fonts\FontRectangle $rectangle, float $x, float $y)
     * @method \SixLabors\Fonts\FontRectangle Inflate(float $width, float $height)
     * @method bool Contains(float $x, float $y)
     * @method bool Contains(\SixLabors\Fonts\FontRectangle $rectangle)
     * @method \SixLabors\Fonts\FontRectangle Offset(float $dx, float $dy)
     * @method bool Equals(\SixLabors\Fonts\FontRectangle $other)
     */
    /**
     * Creates a new  with the specified location and size.
     * @param float $left The left coordinate of the rectangle.
     * @param float $top The top coordinate of the rectangle.
     * @param float $right The right coordinate of the rectangle.
     * @param float $bottom The bottom coordinate of the rectangle.
     * @return \SixLabors\Fonts\FontRectangle The .
     */
    public static function FromLTRB($left, $top, $right, $bottom) {}

    /**
     * Returns the center point of the given .
     * @param \SixLabors\Fonts\FontRectangle $rectangle The rectangle.
     * @return \System\Numerics\Vector2 The .
     */
    public static function Center($rectangle) {}

    /**
     * Creates a FontRectangle that represents the intersection between this FontRectangle and the .
     * @param \SixLabors\Fonts\FontRectangle $rectangle The rectangle.
     * @return \SixLabors\Fonts\FontRectangle New  representing the intersections between the two rectrangles.
     */
    public function Intersect($rectangle) {}

    /**
     * Inflates this  by the specified amount.
     * @param \System\Numerics\Vector2 $size The size.
     * @return \SixLabors\Fonts\FontRectangle New  representing the inflated rectrangle
     */
    public function Inflate($size) {}

    /**
     * Transforms a rectangle by the given matrix.
     * @param \SixLabors\Fonts\FontRectangle $rectangle The source rectangle.
     * @param \System\Numerics\Matrix3x2 $matrix The transformation matrix.
     * @return \SixLabors\Fonts\FontRectangle A transformed .
     */
    public static function Transform($rectangle, $matrix) {}

    /**
     * Creates a rectangle that represents the union between  and .
     * @param \SixLabors\Fonts\FontRectangle $a The first rectangle.
     * @param \SixLabors\Fonts\FontRectangle $b The second rectangle.
     * @return \SixLabors\Fonts\FontRectangle The .
     */
    public static function Union($a, $b) {}

    /**
     * Determines if the specified point is contained within the rectangular region defined by this  .
     * @param \System\Numerics\Vector2 $point The point.
     * @return bool The .
     */
    public function Contains($point) {}

    /**
     * Determines if the specfied  intersects the rectangular region defined by this .
     * @param \SixLabors\Fonts\FontRectangle $rectangle The other Rectange.
     * @return bool The .
     */
    public function IntersectsWith($rectangle) {}

    /**
     * Adjusts the location of this rectangle by the specified amount.
     * @param \System\Numerics\Vector2 $point The point.
     * @return \SixLabors\Fonts\FontRectangle New  representing the offset rectrangle.
     */
    public function Offset($point) {}

    /**
     * @return int
     */
    public function GetHashCode() {}

    /**
     * @return string
     */
    public function ToString() {}

    /**
     * @param \System\Object $obj
     * @return bool
     */
    public function Equals($obj) {}

}
