<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Size
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Stores an ordered pair of integers, which specify a height and width.
 */
class Size extends \System\ValueType
{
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
     * @var bool
     * Gets a value indicating whether this  is empty.
     */
    public $IsEmpty;

    /**
     * @method bool Equals(\SixLabors\ImageSharp\Size $other)
     */
    /**
     * Performs vector addition of two  objects.
     * @param \SixLabors\ImageSharp\Size $left The size on the left hand of the operand.
     * @param \SixLabors\ImageSharp\Size $right The size on the right hand of the operand.
     * @return \SixLabors\ImageSharp\Size The .
     */
    public static function Add($left, $right) {}

    /**
     * Contracts a  by another .
     * @param \SixLabors\ImageSharp\Size $left The size on the left hand of the operand.
     * @param \SixLabors\ImageSharp\Size $right The size on the right hand of the operand.
     * @return \SixLabors\ImageSharp\Size The .
     */
    public static function Subtract($left, $right) {}

    /**
     * Converts a  to a  by performing a ceiling operation on all the dimensions.
     * @param \SixLabors\ImageSharp\SizeF $size The size.
     * @return \SixLabors\ImageSharp\Size The .
     */
    public static function Ceiling($size) {}

    /**
     * Converts a  to a  by performing a round operation on all the dimensions.
     * @param \SixLabors\ImageSharp\SizeF $size The size.
     * @return \SixLabors\ImageSharp\Size The .
     */
    public static function Round($size) {}

    /**
     * Transforms a size by the given matrix.
     * @param \SixLabors\ImageSharp\Size $size The source size.
     * @param \System\Numerics\Matrix3x2 $matrix The transformation matrix.
     * @return \SixLabors\ImageSharp\SizeF A transformed size.
     */
    public static function Transform($size, $matrix) {}

    /**
     * Converts a  to a  by performing a round operation on all the dimensions.
     * @param \SixLabors\ImageSharp\SizeF $size The size.
     * @return \SixLabors\ImageSharp\Size The .
     */
    public static function Truncate($size) {}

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
