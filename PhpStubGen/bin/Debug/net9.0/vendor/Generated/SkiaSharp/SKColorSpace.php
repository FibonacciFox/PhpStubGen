<?php
declare(strict_types=1);

namespace SkiaSharp;

/**
 * Stub generated from .NET type SkiaSharp.SKColorSpace
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a color space.
 */
class SKColorSpace extends \SkiaSharp\SKObject implements \SkiaSharp\ISKNonVirtualReferenceCounted
{
    /**
     * @var bool
     * Gets a value indicating whether or not the color space gamma is near enough to be approximated as sRGB.
     */
    public $GammaIsCloseToSrgb;

    /**
     * @var bool
     * Gets a value indicating whether or not the color space gamma is linear.
     */
    public $GammaIsLinear;

    /**
     * @var bool
     * Gets a value indicating whether or not the color space is sRGB.
     */
    public $IsSrgb;

    /**
     * @var \SkiaSharp\SKColorSpaceType
     * Gets the color space type.
     */
    public $Type;

    /**
     * @var \SkiaSharp\SKNamedGamma
     * Gets the gamma of the color space.
     */
    public $NamedGamma;

    /**
     * @var bool
     * Gets a value indicating whether the transfer function can be represented as coefficients to the standard equation.
     */
    public $IsNumericalTransferFunction;

    /**
     * @method \SkiaSharp\SKColorSpace CreateIcc(\System\IntPtr $input, int $length)
     * @method \SkiaSharp\SKColorSpace CreateIcc(array $input, int $length)
     * @method \SkiaSharp\SKColorSpace CreateIcc(\SkiaSharp\SKData $input)
     * @method \SkiaSharp\SKColorSpace CreateIcc(\SkiaSharp\SKColorSpaceIccProfile $profile)
     * @method \SkiaSharp\SKColorSpace CreateRgb(\SkiaSharp\SKColorSpaceRenderTargetGamma $gamma, \SkiaSharp\SKMatrix44 $toXyzD50, \SkiaSharp\SKColorSpaceFlags $flags)
     * @method \SkiaSharp\SKColorSpace CreateRgb(\SkiaSharp\SKColorSpaceRenderTargetGamma $gamma, \SkiaSharp\SKColorSpaceGamut $gamut, \SkiaSharp\SKColorSpaceFlags $flags)
     * @method \SkiaSharp\SKColorSpace CreateRgb(\SkiaSharp\SKColorSpaceTransferFn $coeffs, \SkiaSharp\SKMatrix44 $toXyzD50, \SkiaSharp\SKColorSpaceFlags $flags)
     * @method \SkiaSharp\SKColorSpace CreateRgb(\SkiaSharp\SKColorSpaceTransferFn $coeffs, \SkiaSharp\SKColorSpaceGamut $gamut, \SkiaSharp\SKColorSpaceFlags $flags)
     * @method \SkiaSharp\SKColorSpace CreateRgb(\SkiaSharp\SKColorSpaceRenderTargetGamma $gamma, \SkiaSharp\SKColorSpaceGamut $gamut)
     * @method \SkiaSharp\SKColorSpace CreateRgb(\SkiaSharp\SKColorSpaceTransferFn $coeffs, \SkiaSharp\SKMatrix44 $toXyzD50)
     * @method \SkiaSharp\SKColorSpace CreateRgb(\SkiaSharp\SKColorSpaceTransferFn $coeffs, \SkiaSharp\SKColorSpaceGamut $gamut)
     * @method \SkiaSharp\SKColorSpace CreateRgb(\SkiaSharp\SKNamedGamma $gamma, \SkiaSharp\SKMatrix44 $toXyzD50)
     * @method \SkiaSharp\SKColorSpace CreateRgb(\SkiaSharp\SKNamedGamma $gamma, \SkiaSharp\SKColorSpaceGamut $gamut)
     * @method \SkiaSharp\SKColorSpace CreateRgb(\SkiaSharp\SKColorSpaceTransferFn $transferFn, \SkiaSharp\SKColorSpaceXyz $toXyzD50)
     * @method bool ToXyzD50(\SkiaSharp\SKMatrix44 $toXyzD50)
     */
    /**
     * Compare two color spaces to determine if they are equivalent.
     * @param \SkiaSharp\SKColorSpace $left The first color space.
     * @param \SkiaSharp\SKColorSpace $right The second color space.
     * @return bool Returns  if both color spaces are equivalent, otherwise .
     */
    public static function Equal($left, $right) {}

    /**
     * Creates a new instance of  that represents the sRGB color space.
     * @return \SkiaSharp\SKColorSpace Returns the new instance of .
     */
    public static function CreateSrgb() {}

    /**
     * Creates a new instance of  with the sRGB primaries, but a linear (1.0) gamma
     * @return \SkiaSharp\SKColorSpace Returns the new instance of .
     */
    public static function CreateSrgbLinear() {}

    /**
     * Creates a new instance of  from an ICC profile.
     * @param array $input The ICC profile data.
     * @return \SkiaSharp\SKColorSpace Returns the new instance of .
     */
    public static function CreateIcc($input) {}

    /**
     * Creates a new instance of  from a transfer function and a color gamut.
     * @param \SkiaSharp\SKColorSpaceRenderTargetGamma $gamma The gamma transfer function.
     * @param \SkiaSharp\SKMatrix44 $toXyzD50 The matrix transformation to XYZ D50.
     * @return \SkiaSharp\SKColorSpace Returns the new instance of .
     */
    public static function CreateRgb($gamma, $toXyzD50) {}

    /**
     * To be added.
     * @return \SkiaSharp\SKColorSpaceTransferFn To be added.
     */
    public function GetNumericalTransferFunction() {}

    /**
     * To be added.
     * @return \SkiaSharp\SKColorSpaceIccProfile To be added.
     */
    public function ToProfile() {}

    /**
     * To be added.
     * @return \SkiaSharp\SKColorSpaceXyz To be added.
     */
    public function ToColorSpaceXyz() {}

    /**
     * To be added.
     * @return \SkiaSharp\SKColorSpace To be added.
     */
    public function ToLinearGamma() {}

    /**
     * To be added.
     * @return \SkiaSharp\SKColorSpace To be added.
     */
    public function ToSrgbGamma() {}

    /**
     * Describes color space gamut as a transformation to XYZ D50.
     * @return \SkiaSharp\SKMatrix44 Returns the matrix if the color gamut can be described as a matrix, otherwise .
     */
    public function ToXyzD50() {}

    /**
     * Describes color space gamut as a transformation from XYZ D50.
     * @return \SkiaSharp\SKMatrix44 Returns the matrix if the color gamut can be described as a matrix, otherwise .
     */
    public function FromXyzD50() {}

    /**
     * @return void
     */
    public function ReferenceNative() {}

    /**
     * @return void
     */
    public function UnreferenceNative() {}

}
