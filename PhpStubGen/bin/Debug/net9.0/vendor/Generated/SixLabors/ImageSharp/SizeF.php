<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.SizeF
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Stores an ordered pair of single precision floating points, which specify a height and width.
 */
class SizeF extends \System\ValueType
{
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
     * @var bool
     * Gets a value indicating whether this  is empty.
     */
    public $IsEmpty;

    /**
     * @method bool Equals(\SixLabors\ImageSharp\SizeF $other)
     */
    /**
     * Performs vector addition of two  objects.
     * @param \SixLabors\ImageSharp\SizeF $left The size on the left hand of the operand.
     * @param \SixLabors\ImageSharp\SizeF $right The size on the right hand of the operand.
     * @return \SixLabors\ImageSharp\SizeF The .
     */
    public static function Add($left, $right) {}

    /**
     * Contracts a  by another .
     * @param \SixLabors\ImageSharp\SizeF $left The size on the left hand of the operand.
     * @param \SixLabors\ImageSharp\SizeF $right The size on the right hand of the operand.
     * @return \SixLabors\ImageSharp\SizeF The .
     */
    public static function Subtract($left, $right) {}

    /**
     * Transforms a size by the given matrix.
     * @param \SixLabors\ImageSharp\SizeF $size The source size.
     * @param \System\Numerics\Matrix3x2 $matrix The transformation matrix.
     * @return \SixLabors\ImageSharp\SizeF A transformed size.
     */
    public static function Transform($size, $matrix) {}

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
