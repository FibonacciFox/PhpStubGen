<?php
declare(strict_types=1);

namespace SkiaSharp;

/**
 * Stub generated from .NET type SkiaSharp.SKMaskFilter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Mask filters perform transformations on an alpha-channel mask before drawing. A mask filter is set using the  property on  type.
 */
class SKMaskFilter extends \SkiaSharp\SKObject implements \SkiaSharp\ISKReferenceCounted
{
    /**
     * @method \SkiaSharp\SKMaskFilter CreateBlur(\SkiaSharp\SKBlurStyle $blurStyle, float $sigma, bool $respectCTM)
     * @method \SkiaSharp\SKMaskFilter CreateBlur(\SkiaSharp\SKBlurStyle $blurStyle, float $sigma, \SkiaSharp\SKBlurMaskFilterFlags $flags)
     * @method \SkiaSharp\SKMaskFilter CreateBlur(\SkiaSharp\SKBlurStyle $blurStyle, float $sigma, \SkiaSharp\SKRect $occluder)
     * @method \SkiaSharp\SKMaskFilter CreateBlur(\SkiaSharp\SKBlurStyle $blurStyle, float $sigma, \SkiaSharp\SKRect $occluder, \SkiaSharp\SKBlurMaskFilterFlags $flags)
     * @method \SkiaSharp\SKMaskFilter CreateBlur(\SkiaSharp\SKBlurStyle $blurStyle, float $sigma, \SkiaSharp\SKRect $occluder, bool $respectCTM)
     */
    /**
     * Converts from the (legacy) idea of specifying the blur "radius" to the standard notion of specifying its sigma.
     * @param float $radius The radius.
     * @return float The sigma.
     */
    public static function ConvertRadiusToSigma($radius) {}

    /**
     * Converts from the standard notion of specifying the blur sigma to the (legacy) idea of specifying its "radius".
     * @param float $sigma The sigma.
     * @return float The radius.
     */
    public static function ConvertSigmaToRadius($sigma) {}

    /**
     * Creates a mask filter that applies a blur.
     * @param \SkiaSharp\SKBlurStyle $blurStyle The style of blurring.
     * @param float $sigma The standard deviation (greater than 0) of the Gaussian blur to apply.
     * @return \SkiaSharp\SKMaskFilter Returns the new , or  on error.
     */
    public static function CreateBlur($blurStyle, $sigma) {}

    /**
     * Creates a mask filter that applies a table lookup on each of the alpha values in the mask.
     * @param array $table The lookup table with exactly 256 elements.
     * @return \SkiaSharp\SKMaskFilter Returns the new , or  on error.
     */
    public static function CreateTable($table) {}

    /**
     * Creates a mask filter that applies gamma.
     * @param float $gamma The gamma.
     * @return \SkiaSharp\SKMaskFilter Returns the new , or  on error.
     */
    public static function CreateGamma($gamma) {}

    /**
     * Creates a mask filter that clips the alpha channel to the specified minimum and maximum alpha values.
     * @param int $min The minimum alpha value.
     * @param int $max The maximum alpha value.
     * @return \SkiaSharp\SKMaskFilter Returns the new , or  on error.
     */
    public static function CreateClip($min, $max) {}

    /**
     * @return \System\IntPtr
     */
    public function get_Handle() {}

}
