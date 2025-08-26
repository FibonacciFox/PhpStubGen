<?php
declare(strict_types=1);

namespace SkiaSharp;

/**
 * Stub generated from .NET type SkiaSharp.SKPoint3
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents an ordered pair of floating-point x-, y- and z-coordinates that defines a point in a three-dimensional plane.
 */
class SKPoint3 extends \System\ValueType
{
    /**
     * @var bool
     * Gets a value indicating whether this  is empty.
     */
    public $IsEmpty;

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
     * Gets or sets the z-coordinate of this .
     */
    public $Z;

    /**
     * @method bool Equals(\System\Object $obj)
     */
    /**
     * Converts this  to a human readable string.
     * @return string A string that represents this .
     */
    public function ToString() {}

    /**
     * Translates a given point by a specified offset.
     * @param \SkiaSharp\SKPoint3 $pt The point to translate.
     * @param \SkiaSharp\SKPoint3 $sz The offset value.
     * @return \SkiaSharp\SKPoint3 Returns the translated point.
     */
    public static function Add($pt, $sz) {}

    /**
     * Translates a given point by the negative of a specified offset.
     * @param \SkiaSharp\SKPoint3 $pt The point to translate.
     * @param \SkiaSharp\SKPoint3 $sz The offset value.
     * @return \SkiaSharp\SKPoint3 Returns the translated point.
     */
    public static function Subtract($pt, $sz) {}

    /**
     * Specifies whether this  contains the same coordinates as the specified .
     * @param \SkiaSharp\SKPoint3 $obj The  to test.
     * @return bool This method returns true if  has the same coordinates as this .
     */
    public function Equals($obj) {}

    /**
     * Calculates the hashcode for this point.
     * @return int Returns the hashcode for this point.
     */
    public function GetHashCode() {}

}
