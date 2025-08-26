<?php
declare(strict_types=1);

namespace SkiaSharp;

/**
 * Stub generated from .NET type SkiaSharp.SKRoundRect
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a rounded rectangle with a potentially different radii for each corner.
 */
class SKRoundRect extends \SkiaSharp\SKObject implements \SkiaSharp\ISKSkipObjectRegistration
{
    /**
     * @var \SkiaSharp\SKRect
     * Gets the rectangle bounds of the rounded rectangle.
     */
    public $Rect;

    /**
     * @var array
     * Gets the radii of the corners.
     */
    public $Radii;

    /**
     * @var \SkiaSharp\SKRoundRectType
     * Gets a value indicating what sub-type of rounded rectangle this instance is.
     */
    public $Type;

    /**
     * @var float
     * Gets the width of the rectangle.
     */
    public $Width;

    /**
     * @var float
     * Gets the height of the rectangle.
     */
    public $Height;

    /**
     * @var bool
     * Gets a value indicating whether the rectangle has a valid bounds, radii and type.
     */
    public $IsValid;

    /**
     * @var bool
     * Gets a value indicating whether all four corners are circular (with the x- and y-axis equal).
     */
    public $AllCornersCircular;

    /**
     * @method void SetRect(\SkiaSharp\SKRect $rect, float $xRadius, float $yRadius)
     * @method void Deflate(float $dx, float $dy)
     * @method void Inflate(float $dx, float $dy)
     * @method void Offset(float $dx, float $dy)
     */
    /**
     * Check to see whether all four corners are circular (with the x- and y-axis equal).
     * @param float $tolerance The difference in the axis allowed before the corners are no longer circular.
     * @return bool
     */
    public function CheckAllCornersCircular($tolerance) {}

    /**
     * Set this rounded rectangle to an empty rectangle (with all values 0).
     * @return void
     */
    public function SetEmpty() {}

    /**
     * Set this rectangle to be a simple rectangle.
     * @param \SkiaSharp\SKRect $rect The simple rectangle.
     * @return void
     */
    public function SetRect($rect) {}

    /**
     * Set this rectangle to be an oval.
     * @param \SkiaSharp\SKRect $rect The outer bounds of the oval.
     * @return void
     */
    public function SetOval($rect) {}

    /**
     * Set this rounded rectangle to a nine-patch rectangle.
     * @param \SkiaSharp\SKRect $rect The interior rectangle.
     * @param float $leftRadius The radii along the x-axis on the left side of the rectangle.
     * @param float $topRadius The radii along the y-axis on the top of the rectangle.
     * @param float $rightRadius The radii along the x-axis on the right side of the rectangle.
     * @param float $bottomRadius The radii along the y-axis on the bottom of the rectangle.
     * @return void
     */
    public function SetNinePatch($rect, $leftRadius, $topRadius, $rightRadius, $bottomRadius) {}

    /**
     * Set this rectangle to be a rounded rectangle.
     * @param \SkiaSharp\SKRect $rect The rectangle.
     * @param array $radii The corner radii.
     * @return void
     */
    public function SetRectRadii($rect, $radii) {}

    /**
     * Determines whether the specified rectangle is wholly contained within the rounded rectangle.
     * @param \SkiaSharp\SKRect $rect The rectangle.
     * @return bool Returns  if the specified rectangle is inside the rounded rectangle, otherwise .
     */
    public function Contains($rect) {}

    /**
     * Retrieves the radii of the specified corner.
     * @param \SkiaSharp\SKRoundRectCorner $corner The corner to retrieve.
     * @return \SkiaSharp\SKPoint Returns the radii of the specified corner.
     */
    public function GetRadii($corner) {}

    /**
     * Deflate the rectangle by the specified amount.
     * @param \SkiaSharp\SKSize $size The amount to deflate the rectangle by.
     * @return void
     */
    public function Deflate($size) {}

    /**
     * Inflate the rectangle by the specified amount.
     * @param \SkiaSharp\SKSize $size The amount to inflate the rectangle by.
     * @return void
     */
    public function Inflate($size) {}

    /**
     * Translate the rectangle by the specified amount.
     * @param \SkiaSharp\SKPoint $pos The amount to translate the rectangle by.
     * @return void
     */
    public function Offset($pos) {}

    /**
     * Create a new rounded rectangle that is transformed by the specified matrix.
     * @param \SkiaSharp\SKMatrix $matrix The transformation matrix.
     * @return \SkiaSharp\SKRoundRect Returns a new, transformed rectangle if the matrix was valid, otherwise null.
     */
    public function Transform($matrix) {}

}
