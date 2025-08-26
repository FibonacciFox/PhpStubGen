<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Rectangle
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Stores a set of four integers that represent the location and size of a rectangle.
 */
class Rectangle extends \System\ValueType
{
    /**
     * @var int
     * Gets or sets the x-coordinate of this .
     */
    public $X;

    /**
     * @var int
     * Gets or sets the y-coordinate of this .
     */
    public $Y;

    /**
     * @var int
     * Gets or sets the width of this .
     */
    public $Width;

    /**
     * @var int
     * Gets or sets the height of this .
     */
    public $Height;

    /**
     * @var \SixLabors\ImageSharp\Point
     * Gets or sets the coordinates of the upper-left corner of the rectangular region represented by this .
     */
    public $Location;

    /**
     * @var \SixLabors\ImageSharp\Size
     * Gets or sets the size of this .
     */
    public $Size;

    /**
     * @var bool
     * Gets a value indicating whether this  is empty.
     */
    public $IsEmpty;

    /**
     * @var int
     * Gets the y-coordinate of the top edge of this .
     */
    public $Top;

    /**
     * @var int
     * Gets the x-coordinate of the right edge of this .
     */
    public $Right;

    /**
     * @var int
     * Gets the y-coordinate of the bottom edge of this .
     */
    public $Bottom;

    /**
     * @var int
     * Gets the x-coordinate of the left edge of this .
     */
    public $Left;

    /**
     * @method \SixLabors\ImageSharp\Rectangle Intersect(\SixLabors\ImageSharp\Rectangle $a, \SixLabors\ImageSharp\Rectangle $b)
     * @method \SixLabors\ImageSharp\Rectangle Inflate(\SixLabors\ImageSharp\Rectangle $rectangle, int $x, int $y)
     * @method void Inflate(int $width, int $height)
     * @method bool Contains(int $x, int $y)
     * @method bool Contains(\SixLabors\ImageSharp\Rectangle $rectangle)
     * @method void Offset(int $dx, int $dy)
     * @method bool Equals(\SixLabors\ImageSharp\Rectangle $other)
     */
    /**
     * Creates a new  with the specified location and size.
     * @param int $left The left coordinate of the rectangle.
     * @param int $top The top coordinate of the rectangle.
     * @param int $right The right coordinate of the rectangle.
     * @param int $bottom The bottom coordinate of the rectangle.
     * @return \SixLabors\ImageSharp\Rectangle The .
     */
    public static function FromLTRB($left, $top, $right, $bottom) {}

    /**
     * Returns the center point of the given .
     * @param \SixLabors\ImageSharp\Rectangle $rectangle The rectangle.
     * @return \SixLabors\ImageSharp\Point The .
     */
    public static function Center($rectangle) {}

    /**
     * Creates a Rectangle that represents the intersection between this Rectangle and the .
     * @param \SixLabors\ImageSharp\Rectangle $rectangle The rectangle.
     * @return void
     */
    public function Intersect($rectangle) {}

    /**
     * Inflates this  by the specified amount.
     * @param \SixLabors\ImageSharp\Size $size The size.
     * @return void
     */
    public function Inflate($size) {}

    /**
     * Converts a  to a  by performing a ceiling operation on all the coordinates.
     * @param \SixLabors\ImageSharp\RectangleF $rectangle The rectangle.
     * @return \SixLabors\ImageSharp\Rectangle The .
     */
    public static function Ceiling($rectangle) {}

    /**
     * Transforms a rectangle by the given matrix.
     * @param \SixLabors\ImageSharp\Rectangle $rectangle The source rectangle.
     * @param \System\Numerics\Matrix3x2 $matrix The transformation matrix.
     * @return \SixLabors\ImageSharp\RectangleF A transformed rectangle.
     */
    public static function Transform($rectangle, $matrix) {}

    /**
     * Converts a  to a  by performing a truncate operation on all the coordinates.
     * @param \SixLabors\ImageSharp\RectangleF $rectangle The rectangle.
     * @return \SixLabors\ImageSharp\Rectangle The .
     */
    public static function Truncate($rectangle) {}

    /**
     * Converts a  to a  by performing a round operation on all the coordinates.
     * @param \SixLabors\ImageSharp\RectangleF $rectangle The rectangle.
     * @return \SixLabors\ImageSharp\Rectangle The .
     */
    public static function Round($rectangle) {}

    /**
     * Creates a rectangle that represents the union between  and .
     * @param \SixLabors\ImageSharp\Rectangle $a The first rectangle.
     * @param \SixLabors\ImageSharp\Rectangle $b The second rectangle.
     * @return \SixLabors\ImageSharp\Rectangle The .
     */
    public static function Union($a, $b) {}

    /**
     * Determines if the specified point is contained within the rectangular region defined by this  .
     * @param \SixLabors\ImageSharp\Point $point The point.
     * @return bool The .
     */
    public function Contains($point) {}

    /**
     * Determines if the specfied  intersects the rectangular region defined by this .
     * @param \SixLabors\ImageSharp\Rectangle $rectangle The other Rectange.
     * @return bool The .
     */
    public function IntersectsWith($rectangle) {}

    /**
     * Adjusts the location of this rectangle by the specified amount.
     * @param \SixLabors\ImageSharp\Point $point The point.
     * @return void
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
