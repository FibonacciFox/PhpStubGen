<?php
declare(strict_types=1);

namespace SkiaSharp;

/**
 * Stub generated from .NET type SkiaSharp.SKPoint
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents an ordered pair of floating-point x- and y-coordinates that defines a point in a two-dimensional plane.
 */
class SKPoint extends \System\ValueType
{
    /**
     * @var bool
     * Gets a value indicating whether this point is empty.
     */
    public $IsEmpty;

    /**
     * @var float
     * Gets the Euclidean distance from the origin (0, 0).
     */
    public $Length;

    /**
     * @var float
     * Gets the Euclidean distance squared from the origin (0, 0).
     */
    public $LengthSquared;

    /**
     * @var float
     * Gets or sets the x-coordinate of this .
     */
    public $X;

    /**
     * @var float
     * Gets or sets the x-coordinate of this .
     */
    public $Y;

    /**
     * @method void Offset(float $dx, float $dy)
     * @method \SkiaSharp\SKPoint Add(\SkiaSharp\SKPoint $pt, \SkiaSharp\SKSize $sz)
     * @method \SkiaSharp\SKPoint Add(\SkiaSharp\SKPoint $pt, \SkiaSharp\SKPointI $sz)
     * @method \SkiaSharp\SKPoint Add(\SkiaSharp\SKPoint $pt, \SkiaSharp\SKPoint $sz)
     * @method \SkiaSharp\SKPoint Subtract(\SkiaSharp\SKPoint $pt, \SkiaSharp\SKSize $sz)
     * @method \SkiaSharp\SKPoint Subtract(\SkiaSharp\SKPoint $pt, \SkiaSharp\SKPointI $sz)
     * @method \SkiaSharp\SKPoint Subtract(\SkiaSharp\SKPoint $pt, \SkiaSharp\SKPoint $sz)
     * @method bool Equals(\System\Object $obj)
     */
    /**
     * Translates a given point by a specified offset.
     * @param \SkiaSharp\SKPoint $p The offset value.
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
     * @param \SkiaSharp\SKPoint $point The point to normalize.
     * @return \SkiaSharp\SKPoint Returns a point with a length of one.
     */
    public static function Normalize($point) {}

    /**
     * Calculate the Euclidean distance between two points.
     * @param \SkiaSharp\SKPoint $point The first point.
     * @param \SkiaSharp\SKPoint $other The second point.
     * @return float Returns the Euclidean distance between two points.
     */
    public static function Distance($point, $other) {}

    /**
     * Calculate the Euclidean distance squared between two points.
     * @param \SkiaSharp\SKPoint $point The first point.
     * @param \SkiaSharp\SKPoint $other The second point.
     * @return float Returns the Euclidean distance squared between two points.
     */
    public static function DistanceSquared($point, $other) {}

    /**
     * Returns the reflection of a point off a surface that has the specified normal.
     * @param \SkiaSharp\SKPoint $point The point to reflect.
     * @param \SkiaSharp\SKPoint $normal The normal.
     * @return \SkiaSharp\SKPoint Returns the reflection of a point.
     */
    public static function Reflect($point, $normal) {}

    /**
     * Translates a given point by a specified size.
     * @param \SkiaSharp\SKPoint $pt The point to translate
     * @param \SkiaSharp\SKSizeI $sz The offset size.
     * @return \SkiaSharp\SKPoint Returns the translated point.
     */
    public static function Add($pt, $sz) {}

    /**
     * Translates a  by the negative of a specified size.
     * @param \SkiaSharp\SKPoint $pt The  to translate.
     * @param \SkiaSharp\SKSizeI $sz The  that specifies the numbers to subtract from the coordinates of .
     * @return \SkiaSharp\SKPoint The translated .
     */
    public static function Subtract($pt, $sz) {}

    /**
     * Specifies whether this  contains the same coordinates as the specified .
     * @param \SkiaSharp\SKPoint $obj The  to test.
     * @return bool This method returns true if  has the same coordinates as this .
     */
    public function Equals($obj) {}

    /**
     * Calculates the hashcode for this point.
     * @return int Returns the hashcode for this point.
     */
    public function GetHashCode() {}

}
