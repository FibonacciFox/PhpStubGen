<?php
declare(strict_types=1);

namespace SkiaSharp;

/**
 * Stub generated from .NET type SkiaSharp.SKSizeI
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Stores an ordered pair of integers describing the width and height of a rectangle.
 */
class SKSizeI extends \System\ValueType
{
    /**
     * @var bool
     * Gets a value that indicates whether this  structure has zero width and height.
     */
    public $IsEmpty;

    /**
     * @var int
     * Gets or sets the horizontal component of this  structure.
     */
    public $Width;

    /**
     * @var int
     * Gets or sets the vertical component of this  structure.
     */
    public $Height;

    /**
     * @method bool Equals(\System\Object $obj)
     */
    /**
     * Converts a  structure to a  structure.
     * @return \SkiaSharp\SKPointI Returns a  structure.
     */
    public function ToPointI() {}

    /**
     * Converts this  to a human readable string.
     * @return string A string that represents this .
     */
    public function ToString() {}

    /**
     * Adds the width and height of one  structure to the width and height of another  structure.
     * @param \SkiaSharp\SKSizeI $sz1 The first  structure to add.
     * @param \SkiaSharp\SKSizeI $sz2 The second  structure to add.
     * @return \SkiaSharp\SKSizeI A  structure that is the result of the addition operation.
     */
    public static function Add($sz1, $sz2) {}

    /**
     * Subtracts the width and height of one  structure from the width and height of another  structure.
     * @param \SkiaSharp\SKSizeI $sz1 The  structure on the left side of the subtraction operator.
     * @param \SkiaSharp\SKSizeI $sz2 The  structure on the right side of the subtraction operator.
     * @return \SkiaSharp\SKSizeI A  that is the result of the subtraction operation.
     */
    public static function Subtract($sz1, $sz2) {}

    /**
     * Tests to see whether the specified object is a  structure with the same dimensions as this  structure.
     * @param \SkiaSharp\SKSizeI $obj The  to test.
     * @return bool This method returns true if  has the same coordinates as this .
     */
    public function Equals($obj) {}

    /**
     * Returns a hash code for this  structure.
     * @return int An integer value that specifies a hash value for this  structure.
     */
    public function GetHashCode() {}

}
