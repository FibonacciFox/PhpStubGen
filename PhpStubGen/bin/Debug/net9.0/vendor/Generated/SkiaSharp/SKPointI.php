<?php
declare(strict_types=1);

namespace SkiaSharp;

/**
 * Stub generated from .NET type SkiaSharp.SKPointI
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents an ordered pair of integer x- and y-coordinates that defines a point in a two-dimensional plane.
 */
class SKPointI extends \System\ValueType
{
    /**
     * @var bool
     * Gets a value indicating whether this  is empty.
     */
    public $IsEmpty;

    /**
     * @var int
     * Gets the Euclidean distance from the origin (0, 0).
     */
    public $Length;

    /**
     * @var int
     * Gets the Euclidean distance squared from the origin (0, 0).
     */
    public $LengthSquared;

    /**
     * @var int
     * Gets or sets the x-coordinate of this .
     */
    public $X;

    /**
     * @var int
     * Gets or sets the y-coordinate of this
     */
    public $Y;

    /**
     * @method void Offset(int $dx, int $dy)
     * @method \SkiaSharp\SKPointI Add(\SkiaSharp\SKPointI $pt, \SkiaSharp\SKPointI $sz)
     * @method \SkiaSharp\SKPointI Subtract(\SkiaSharp\SKPointI $pt, \SkiaSharp\SKPointI $sz)
     * @method bool Equals(\System\Object $obj)
     */
    /**
     * Translates this  by the specified .
     * @param \SkiaSharp\SKPointI $p The  used to offset this .
     * @return void
     */
    public function Offset($p) {}

    /**
     * Converts this  to a human readable string.
     * @return string A string that represents this .
     */
    public function ToString() {}

    /**
     * Returns a point with the same direction as the specified point, but with a length of one.
     * @param \SkiaSharp\SKPointI $point The point to normalize.
     * @return \SkiaSharp\SKPointI Returns a point with a length of one.
     */
    public static function Normalize($point) {}

    /**
     * Calculate the Euclidean distance between two points.
     * @param \SkiaSharp\SKPointI $point The first point.
     * @param \SkiaSharp\SKPointI $other The second point.
     * @return float Returns the Euclidean distance between two points.
     */
    public static function Distance($point, $other) {}

    /**
     * Calculate the Euclidean distance squared between two points.
     * @param \SkiaSharp\SKPointI $point The first point.
     * @param \SkiaSharp\SKPointI $other The second point.
     * @return float Returns the Euclidean distance squared between two points.
     */
    public static function DistanceSquared($point, $other) {}

    /**
     * Returns the reflection of a point off a surface that has the specified normal.
     * @param \SkiaSharp\SKPointI $point The point to reflect.
     * @param \SkiaSharp\SKPointI $normal The normal.
     * @return \SkiaSharp\SKPointI Returns the reflection of a point.
     */
    public static function Reflect($point, $normal) {}

    /**
     * Converts the specified  to a  by rounding the values of the  to the next higher integer values.
     * @param \SkiaSharp\SKPoint $value The  to convert.
     * @return \SkiaSharp\SKPointI The  this method converts to.
     */
    public static function Ceiling($value) {}

    /**
     * Converts the specified  to a  object by rounding the  values to the nearest integer.
     * @param \SkiaSharp\SKPoint $value The  to convert.
     * @return \SkiaSharp\SKPointI The  this method converts to.
     */
    public static function Round($value) {}

    /**
     * Converts the specified  to a  by truncating the values of the .
     * @param \SkiaSharp\SKPoint $value The  to convert.
     * @return \SkiaSharp\SKPointI The  this method converts to.
     */
    public static function Truncate($value) {}

    /**
     * Translates a given  by the specified .
     * @param \SkiaSharp\SKPointI $pt The point to translate.
     * @param \SkiaSharp\SKSizeI $sz The size that specifies the number to add to the coordinates of .
     * @return \SkiaSharp\SKPointI The translated point.
     */
    public static function Add($pt, $sz) {}

    /**
     * Returns the result of subtracting specified  from the specified .
     * @param \SkiaSharp\SKPointI $pt The  to be subtracted from.
     * @param \SkiaSharp\SKSizeI $sz The  to subtract from the .
     * @return \SkiaSharp\SKPointI The  that is the result of the subtraction operation.
     */
    public static function Subtract($pt, $sz) {}

    /**
     * Specifies whether this  contains the same coordinates as the specified .
     * @param \SkiaSharp\SKPointI $obj The  to test.
     * @return bool This method returns true if  has the same coordinates as this .
     */
    public function Equals($obj) {}

    /**
     * Calculates the hashcode for this point.
     * @return int Returns the hashcode for this point.
     */
    public function GetHashCode() {}

}
