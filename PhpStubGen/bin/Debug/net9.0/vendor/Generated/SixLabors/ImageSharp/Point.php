<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Point
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents an ordered pair of integer x- and y-coordinates that defines a point in a two-dimensional plane.
 */
class Point extends \System\ValueType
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
     * @var bool
     * Gets a value indicating whether this  is empty.
     */
    public $IsEmpty;

    /**
     * @method \SixLabors\ImageSharp\Point Round(\System\Numerics\Vector2 $vector)
     * @method void Offset(int $dx, int $dy)
     * @method bool Equals(\SixLabors\ImageSharp\Point $other)
     */
    /**
     * Translates a  by the negative of a given .
     * @param \SixLabors\ImageSharp\Point $point The point on the left hand of the operand.
     * @param \SixLabors\ImageSharp\Size $size The size on the right hand of the operand.
     * @return \SixLabors\ImageSharp\Point The .
     */
    public static function Add($point, $size) {}

    /**
     * Translates a  by the negative of a given value.
     * @param \SixLabors\ImageSharp\Point $point The point on the left hand of the operand.
     * @param int $value The value on the right hand of the operand.
     * @return \SixLabors\ImageSharp\Point The .
     */
    public static function Multiply($point, $value) {}

    /**
     * Translates a  by the negative of a given .
     * @param \SixLabors\ImageSharp\Point $point The point on the left hand of the operand.
     * @param \SixLabors\ImageSharp\Size $size The size on the right hand of the operand.
     * @return \SixLabors\ImageSharp\Point The .
     */
    public static function Subtract($point, $size) {}

    /**
     * Converts a  to a  by performing a ceiling operation on all the coordinates.
     * @param \SixLabors\ImageSharp\PointF $point The point.
     * @return \SixLabors\ImageSharp\Point The .
     */
    public static function Ceiling($point) {}

    /**
     * Converts a  to a  by performing a round operation on all the coordinates.
     * @param \SixLabors\ImageSharp\PointF $point The point.
     * @return \SixLabors\ImageSharp\Point The .
     */
    public static function Round($point) {}

    /**
     * Converts a  to a  by performing a truncate operation on all the coordinates.
     * @param \SixLabors\ImageSharp\PointF $point The point.
     * @return \SixLabors\ImageSharp\Point The .
     */
    public static function Truncate($point) {}

    /**
     * Transforms a point by a specified 3x2 matrix.
     * @param \SixLabors\ImageSharp\Point $point The point to transform.
     * @param \System\Numerics\Matrix3x2 $matrix The transformation matrix used.
     * @return \SixLabors\ImageSharp\Point The transformed .
     */
    public static function Transform($point, $matrix) {}

    /**
     * Translates this  by the specified amount.
     * @param \SixLabors\ImageSharp\Point $point The  used offset this .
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
