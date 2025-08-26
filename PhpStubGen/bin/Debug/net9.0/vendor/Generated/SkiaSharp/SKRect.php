<?php
declare(strict_types=1);

namespace SkiaSharp;

/**
 * Stub generated from .NET type SkiaSharp.SKRect
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Stores a set of four floating-point numbers that represent the upper-left corner and lower-right corner of a rectangle.
 */
class SKRect extends \System\ValueType
{
    /**
     * @var float
     * Gets the x-coordinate of the middle of this rectangle.
     */
    public $MidX;

    /**
     * @var float
     * Gets the y-coordinate of the middle of this rectangle.
     */
    public $MidY;

    /**
     * @var float
     * Gets the width of the rectangle.
     */
    public $Width;

    /**
     * @var float
     * Gets the height of the .
     */
    public $Height;

    /**
     * @var bool
     * Gets a value indicating whether this rectangle has a zero size and location.
     */
    public $IsEmpty;

    /**
     * @var \SkiaSharp\SKSize
     * Gets or sets the size of the rectangle.
     */
    public $Size;

    /**
     * @var \SkiaSharp\SKPoint
     * Gets or sets the offset of the rectangle.
     */
    public $Location;

    /**
     * @var \SkiaSharp\SKRect
     * Gets this rectangle and a new rectangle with a positive width and height.
     */
    public $Standardized;

    /**
     * @var float
     * Gets or sets the x-coordinate of the left edge of this  structure.
     */
    public $Left;

    /**
     * @var float
     * Gets or sets the y-coordinate of the top edge of this  structure.
     */
    public $Top;

    /**
     * @var float
     * Gets or sets the x-coordinate of the right edge of this  structure.
     */
    public $Right;

    /**
     * @var float
     * Gets or sets the y-coordinate of the bottom edge of this  structure.
     */
    public $Bottom;

    /**
     * @method \SkiaSharp\SKRect Inflate(\SkiaSharp\SKRect $rect, float $x, float $y)
     * @method void Inflate(float $x, float $y)
     * @method \SkiaSharp\SKRect Intersect(\SkiaSharp\SKRect $a, \SkiaSharp\SKRect $b)
     * @method \SkiaSharp\SKRect Union(\SkiaSharp\SKRect $a, \SkiaSharp\SKRect $b)
     * @method bool Contains(float $x, float $y)
     * @method bool Contains(\SkiaSharp\SKRect $rect)
     * @method void Offset(float $x, float $y)
     * @method \SkiaSharp\SKRect Create(\SkiaSharp\SKPoint $location, \SkiaSharp\SKSize $size)
     * @method \SkiaSharp\SKRect Create(float $width, float $height)
     * @method \SkiaSharp\SKRect Create(float $x, float $y, float $width, float $height)
     * @method bool Equals(\System\Object $obj)
     */
    /**
     * Calculates the largest rectangle that will fit inside the current rectangle using the specified size.
     * @param \SkiaSharp\SKSize $size The size of the existing rectangle.
     * @return \SkiaSharp\SKRect Returns the largest rectangle that will fit inside the current rectangle.
     */
    public function AspectFit($size) {}

    /**
     * Calculates the smallest rectangle that will fill the current rectangle using the specified size.
     * @param \SkiaSharp\SKSize $size The size of the existing rectangle.
     * @return \SkiaSharp\SKRect Returns the smallest rectangle that will fill the current rectangle.
     */
    public function AspectFill($size) {}

    /**
     * Enlarges this  structure by the specified amount.
     * @param \SkiaSharp\SKSize $size The amount to inflate this .
     * @return void
     */
    public function Inflate($size) {}

    /**
     * Replaces this  structure with the intersection of itself and the specified  structure.
     * @param \SkiaSharp\SKRect $rect The rectangle to intersect.
     * @return void
     */
    public function Intersect($rect) {}

    /**
     * Replaces this  structure with the union of itself and the specified  structure.
     * @param \SkiaSharp\SKRect $rect A rectangle to union.
     * @return void
     */
    public function Union($rect) {}

    /**
     * Determines whether the specified point is inside this rectangle.
     * @param \SkiaSharp\SKPoint $pt The point to test.
     * @return bool Returns true if the point is inside this rectangle, otherwise false.
     */
    public function Contains($pt) {}

    /**
     * Determines if this rectangle intersects with another rectangle.
     * @param \SkiaSharp\SKRect $rect The rectangle to test.
     * @return bool This method returns true if there is any intersection.
     */
    public function IntersectsWith($rect) {}

    /**
     * Determines if this rectangle intersects with another rectangle.
     * @param \SkiaSharp\SKRect $rect The rectangle to test.
     * @return bool This method returns true if there is any intersection.
     */
    public function IntersectsWithInclusive($rect) {}

    /**
     * Translates the this rectangle by the specified amount.
     * @param \SkiaSharp\SKPoint $pos The amount to offset the rectangle.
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
     * @param \SkiaSharp\SKSize $size The rectangle size.
     * @return \SkiaSharp\SKRect Returns the new rectangle.
     */
    public static function Create($size) {}

    /**
     * Specifies whether this rectangle contains the same coordinates as the specified .
     * @param \SkiaSharp\SKRect $obj The  to test.
     * @return bool This method returns true if  has the same coordinates as this .
     */
    public function Equals($obj) {}

    /**
     * Calculates the hashcode for this rectangle.
     * @return int Returns the hashcode for this rectangle.
     */
    public function GetHashCode() {}

}
