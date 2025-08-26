<?php
declare(strict_types=1);

namespace SkiaSharp;

/**
 * Stub generated from .NET type SkiaSharp.SKRectI
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Stores a set of four integers that represent the upper-left corner and lower-right corner of a rectangle.
 */
class SKRectI extends \System\ValueType
{
    /**
     * @var int
     * Gets the x-coordinate of the middle of this rectangle.
     */
    public $MidX;

    /**
     * @var int
     * Gets the y-coordinate of the middle of this rectangle.
     */
    public $MidY;

    /**
     * @var int
     * Gets the width of the .
     */
    public $Width;

    /**
     * @var int
     * Gets the height of the .
     */
    public $Height;

    /**
     * @var bool
     * Gets a value indicating whether this rectangle has a zero size and location.
     */
    public $IsEmpty;

    /**
     * @var \SkiaSharp\SKSizeI
     * Gets or sets the size of the .
     */
    public $Size;

    /**
     * @var \SkiaSharp\SKPointI
     * Gets or sets the offset of the rectangle.
     */
    public $Location;

    /**
     * @var \SkiaSharp\SKRectI
     * Gets this rectangle and a new rectangle with a positive width and height.
     */
    public $Standardized;

    /**
     * @var int
     * Gets or sets the x-coordinate of the left edge of this  structure.
     */
    public $Left;

    /**
     * @var int
     * Gets or sets the y-coordinate of the top edge of this  structure.
     */
    public $Top;

    /**
     * @var int
     * Gets or sets the x-coordinate of the right edge of this  structure.
     */
    public $Right;

    /**
     * @var int
     * Gets or sets the y-coordinate of the bottom edge of this  structure.
     */
    public $Bottom;

    /**
     * @method \SkiaSharp\SKRectI Ceiling(\SkiaSharp\SKRect $value, bool $outwards)
     * @method \SkiaSharp\SKRectI Inflate(\SkiaSharp\SKRectI $rect, int $x, int $y)
     * @method void Inflate(int $width, int $height)
     * @method \SkiaSharp\SKRectI Intersect(\SkiaSharp\SKRectI $a, \SkiaSharp\SKRectI $b)
     * @method \SkiaSharp\SKRectI Floor(\SkiaSharp\SKRect $value, bool $inwards)
     * @method \SkiaSharp\SKRectI Union(\SkiaSharp\SKRectI $a, \SkiaSharp\SKRectI $b)
     * @method bool Contains(int $x, int $y)
     * @method bool Contains(\SkiaSharp\SKRectI $rect)
     * @method void Offset(int $x, int $y)
     * @method \SkiaSharp\SKRectI Create(\SkiaSharp\SKPointI $location, \SkiaSharp\SKSizeI $size)
     * @method \SkiaSharp\SKRectI Create(int $width, int $height)
     * @method \SkiaSharp\SKRectI Create(int $x, int $y, int $width, int $height)
     * @method bool Equals(\System\Object $obj)
     */
    /**
     * Calculates the largest rectangle that will fit inside the current rectangle using the specified size.
     * @param \SkiaSharp\SKSizeI $size The size of the existing rectangle.
     * @return \SkiaSharp\SKRectI Returns the largest rectangle that will fit inside the current rectangle.
     */
    public function AspectFit($size) {}

    /**
     * Calculates the smallest rectangle that will fill the current rectangle using the specified size.
     * @param \SkiaSharp\SKSizeI $size The size of the existing rectangle.
     * @return \SkiaSharp\SKRectI Returns the smallest rectangle that will fill the current rectangle.
     */
    public function AspectFill($size) {}

    /**
     * Converts the specified  structure to a  structure by rounding the  values to the next higher integer values.
     * @param \SkiaSharp\SKRect $value The  structure to be converted.
     * @return \SkiaSharp\SKRectI Returns a .
     */
    public static function Ceiling($value) {}

    /**
     * Enlarges this  structure by the specified amount.
     * @param \SkiaSharp\SKSizeI $size The amount to inflate this .
     * @return void
     */
    public function Inflate($size) {}

    /**
     * Replaces this  structure with the intersection of itself and the specified  structure.
     * @param \SkiaSharp\SKRectI $rect The rectangle to intersect.
     * @return void
     */
    public function Intersect($rect) {}

    /**
     * Converts the specified  structure to a  structure by rounding the  values to the nearest integer values.
     * @param \SkiaSharp\SKRect $value The  structure to be converted.
     * @return \SkiaSharp\SKRectI Returns a .
     */
    public static function Round($value) {}

    /**
     * Converts the specified  structure to a  structure by rounding the  values to the closest lower integer values.
     * @param \SkiaSharp\SKRect $value The  structure to be converted.
     * @return \SkiaSharp\SKRectI Returns a .
     */
    public static function Floor($value) {}

    /**
     * Converts the specified  structure to a  structure by truncating the  values.
     * @param \SkiaSharp\SKRect $value The  to be converted.
     * @return \SkiaSharp\SKRectI The truncated value of the .
     */
    public static function Truncate($value) {}

    /**
     * Replaces this  structure with the union of itself and the specified  structure.
     * @param \SkiaSharp\SKRectI $rect A rectangle to union.
     * @return void
     */
    public function Union($rect) {}

    /**
     * Determines whether the specified point is inside this rectangle.
     * @param \SkiaSharp\SKPointI $pt The point to test.
     * @return bool Returns true if the point is inside this rectangle, otherwise false.
     */
    public function Contains($pt) {}

    /**
     * Determines if this rectangle intersects with another rectangle.
     * @param \SkiaSharp\SKRectI $rect The rectangle to test.
     * @return bool This method returns true if there is any intersection.
     */
    public function IntersectsWith($rect) {}

    /**
     * Determines if this rectangle intersects with another rectangle.
     * @param \SkiaSharp\SKRectI $rect The rectangle to test.
     * @return bool This method returns true if there is any intersection.
     */
    public function IntersectsWithInclusive($rect) {}

    /**
     * Translates the this rectangle by the specified amount.
     * @param \SkiaSharp\SKPointI $pos The amount to offset the rectangle.
     * @return void
     */
    public function Offset($pos) {}

    /**
     * Converts this  to a human readable string.
     * @return string A string that represents this .
     */
    public function ToString() {}

    /**
     * Creates a new rectangle with the specified size.
     * @param \SkiaSharp\SKSizeI $size The rectangle size.
     * @return \SkiaSharp\SKRectI Returns the new rectangle.
     */
    public static function Create($size) {}

    /**
     * Specifies whether this rectangle contains the same coordinates as the specified .
     * @param \SkiaSharp\SKRectI $obj The  to test.
     * @return bool This method returns true if  has the same coordinates as this .
     */
    public function Equals($obj) {}

    /**
     * Calculates the hashcode for this rectangle.
     * @return int Returns the hashcode for this rectangle.
     */
    public function GetHashCode() {}

}
