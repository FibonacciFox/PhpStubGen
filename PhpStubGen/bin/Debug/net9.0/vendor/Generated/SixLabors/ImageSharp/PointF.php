<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.PointF
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents an ordered pair of single precision floating point x- and y-coordinates that defines a point in a two-dimensional plane.
 */
class PointF extends \System\ValueType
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
     * @var bool
     * Gets a value indicating whether this  is empty.
     */
    public $IsEmpty;

    /**
     * @method \SixLabors\ImageSharp\PointF Add(\SixLabors\ImageSharp\PointF $point, \SixLabors\ImageSharp\PointF $pointb)
     * @method \SixLabors\ImageSharp\PointF Subtract(\SixLabors\ImageSharp\PointF $point, \SixLabors\ImageSharp\PointF $pointb)
     * @method void Offset(float $dx, float $dy)
     * @method bool Equals(\SixLabors\ImageSharp\PointF $other)
     */
    /**
     * Translates a  by the given .
     * @param \SixLabors\ImageSharp\PointF $point The point on the left hand of the operand.
     * @param \SixLabors\ImageSharp\SizeF $size The size on the right hand of the operand.
     * @return \SixLabors\ImageSharp\PointF The .
     */
    public static function Add($point, $size) {}

    /**
     * Translates a  by the negative of a given .
     * @param \SixLabors\ImageSharp\PointF $point The point on the left hand of the operand.
     * @param \SixLabors\ImageSharp\SizeF $size The size on the right hand of the operand.
     * @return \SixLabors\ImageSharp\PointF The .
     */
    public static function Subtract($point, $size) {}

    /**
     * Translates a  by the multiplying the X and Y by the given value.
     * @param \SixLabors\ImageSharp\PointF $point The point on the left hand of the operand.
     * @param float $right The value on the right hand of the operand.
     * @return \SixLabors\ImageSharp\PointF The .
     */
    public static function Multiply($point, $right) {}

    /**
     * Transforms a point by a specified 3x2 matrix.
     * @param \SixLabors\ImageSharp\PointF $point The point to transform.
     * @param \System\Numerics\Matrix3x2 $matrix The transformation matrix used.
     * @return \SixLabors\ImageSharp\PointF The transformed .
     */
    public static function Transform($point, $matrix) {}

    /**
     * Translates this  by the specified amount.
     * @param \SixLabors\ImageSharp\PointF $point The  used offset this .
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
