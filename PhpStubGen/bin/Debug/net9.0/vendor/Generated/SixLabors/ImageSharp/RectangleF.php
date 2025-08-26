<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.RectangleF
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Stores a set of four single precision floating points that represent the location and size of a rectangle.
 */
class RectangleF extends \System\ValueType
{
    /**
     * @var float
     * Gets or sets the x-coordinate of this .
     */
    public $X;

    /**
     * @var float
     * Gets or sets the y-coordinate of this .
     */
    public $Y;

    /**
     * @var float
     * Gets or sets the width of this .
     */
    public $Width;

    /**
     * @var float
     * Gets or sets the height of this .
     */
    public $Height;

    /**
     * @var \SixLabors\ImageSharp\PointF
     * Gets or sets the coordinates of the upper-left corner of the rectangular region represented by this .
     */
    public $Location;

    /**
     * @var \SixLabors\ImageSharp\SizeF
     * Gets or sets the size of this .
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
     * @method \SixLabors\ImageSharp\RectangleF Intersect(\SixLabors\ImageSharp\RectangleF $a, \SixLabors\ImageSharp\RectangleF $b)
     * @method \SixLabors\ImageSharp\RectangleF Inflate(\SixLabors\ImageSharp\RectangleF $rectangle, float $x, float $y)
     * @method void Inflate(float $width, float $height)
     * @method bool Contains(float $x, float $y)
     * @method bool Contains(\SixLabors\ImageSharp\RectangleF $rectangle)
     * @method void Offset(float $dx, float $dy)
     * @method bool Equals(\SixLabors\ImageSharp\RectangleF $other)
     */
    /**
     * Creates a new  with the specified location and size.
     * @param float $left The left coordinate of the rectangle.
     * @param float $top The top coordinate of the rectangle.
     * @param float $right The right coordinate of the rectangle.
     * @param float $bottom The bottom coordinate of the rectangle.
     * @return \SixLabors\ImageSharp\RectangleF The .
     */
    public static function FromLTRB($left, $top, $right, $bottom) {}

    /**
     * Returns the center point of the given .
     * @param \SixLabors\ImageSharp\RectangleF $rectangle The rectangle.
     * @return \SixLabors\ImageSharp\PointF The .
     */
    public static function Center($rectangle) {}

    /**
     * Creates a RectangleF that represents the intersection between this RectangleF and the .
     * @param \SixLabors\ImageSharp\RectangleF $rectangle The rectangle.
     * @return void
     */
    public function Intersect($rectangle) {}

    /**
     * Inflates this  by the specified amount.
     * @param \SixLabors\ImageSharp\SizeF $size The size.
     * @return void
     */
    public function Inflate($size) {}

    /**
     * Transforms a rectangle by the given matrix.
     * @param \SixLabors\ImageSharp\RectangleF $rectangle The source rectangle.
     * @param \System\Numerics\Matrix3x2 $matrix The transformation matrix.
     * @return \SixLabors\ImageSharp\RectangleF A transformed .
     */
    public static function Transform($rectangle, $matrix) {}

    /**
     * Creates a rectangle that represents the union between  and .
     * @param \SixLabors\ImageSharp\RectangleF $a The first rectangle.
     * @param \SixLabors\ImageSharp\RectangleF $b The second rectangle.
     * @return \SixLabors\ImageSharp\RectangleF The .
     */
    public static function Union($a, $b) {}

    /**
     * Determines if the specified point is contained within the rectangular region defined by this  .
     * @param \SixLabors\ImageSharp\PointF $point The point.
     * @return bool The .
     */
    public function Contains($point) {}

    /**
     * Determines if the specfied  intersects the rectangular region defined by this .
     * @param \SixLabors\ImageSharp\RectangleF $rectangle The other Rectange.
     * @return bool The .
     */
    public function IntersectsWith($rectangle) {}

    /**
     * Adjusts the location of this rectangle by the specified amount.
     * @param \SixLabors\ImageSharp\PointF $point The point.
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
