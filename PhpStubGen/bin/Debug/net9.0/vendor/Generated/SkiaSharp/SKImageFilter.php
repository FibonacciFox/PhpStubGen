<?php
declare(strict_types=1);

namespace SkiaSharp;

/**
 * Stub generated from .NET type SkiaSharp.SKImageFilter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Image filters for use with the  property of a .
 */
class SKImageFilter extends \SkiaSharp\SKObject implements \SkiaSharp\ISKReferenceCounted
{
    /**
     * @method \SkiaSharp\SKImageFilter CreateMatrix(\SkiaSharp\SKMatrix $matrix, \SkiaSharp\SKFilterQuality $quality, \SkiaSharp\SKImageFilter $input)
     * @method \SkiaSharp\SKImageFilter CreateAlphaThreshold(\SkiaSharp\SKRectI $region, float $innerThreshold, float $outerThreshold, \SkiaSharp\SKImageFilter $input)
     * @method \SkiaSharp\SKImageFilter CreateAlphaThreshold(\SkiaSharp\SKRegion $region, float $innerThreshold, float $outerThreshold, \SkiaSharp\SKImageFilter $input)
     * @method \SkiaSharp\SKImageFilter CreateBlur(float $sigmaX, float $sigmaY, \SkiaSharp\SKImageFilter $input)
     * @method \SkiaSharp\SKImageFilter CreateBlur(float $sigmaX, float $sigmaY, \SkiaSharp\SKImageFilter $input, \SkiaSharp\SKRect $cropRect)
     * @method \SkiaSharp\SKImageFilter CreateBlur(float $sigmaX, float $sigmaY, \SkiaSharp\SKImageFilter $input, \SkiaSharp\SKImageFilter\CropRect $cropRect)
     * @method \SkiaSharp\SKImageFilter CreateBlur(float $sigmaX, float $sigmaY, \SkiaSharp\SKShaderTileMode $tileMode)
     * @method \SkiaSharp\SKImageFilter CreateBlur(float $sigmaX, float $sigmaY, \SkiaSharp\SKShaderTileMode $tileMode, \SkiaSharp\SKImageFilter $input)
     * @method \SkiaSharp\SKImageFilter CreateBlur(float $sigmaX, float $sigmaY, \SkiaSharp\SKShaderTileMode $tileMode, \SkiaSharp\SKImageFilter $input, \SkiaSharp\SKRect $cropRect)
     * @method \SkiaSharp\SKImageFilter CreateBlur(float $sigmaX, float $sigmaY, \SkiaSharp\SKShaderTileMode $tileMode, \SkiaSharp\SKImageFilter $input, \SkiaSharp\SKImageFilter\CropRect $cropRect)
     * @method \SkiaSharp\SKImageFilter CreateColorFilter(\SkiaSharp\SKColorFilter $cf, \SkiaSharp\SKImageFilter $input)
     * @method \SkiaSharp\SKImageFilter CreateColorFilter(\SkiaSharp\SKColorFilter $cf, \SkiaSharp\SKImageFilter $input, \SkiaSharp\SKRect $cropRect)
     * @method \SkiaSharp\SKImageFilter CreateColorFilter(\SkiaSharp\SKColorFilter $cf, \SkiaSharp\SKImageFilter $input, \SkiaSharp\SKImageFilter\CropRect $cropRect)
     * @method \SkiaSharp\SKImageFilter CreateDisplacementMapEffect(\SkiaSharp\SKDisplacementMapEffectChannelSelectorType $xChannelSelector, \SkiaSharp\SKDisplacementMapEffectChannelSelectorType $yChannelSelector, float $scale, \SkiaSharp\SKImageFilter $displacement, \SkiaSharp\SKImageFilter $input, \SkiaSharp\SKImageFilter\CropRect $cropRect)
     * @method \SkiaSharp\SKImageFilter CreateDisplacementMapEffect(\SkiaSharp\SKColorChannel $xChannelSelector, \SkiaSharp\SKColorChannel $yChannelSelector, float $scale, \SkiaSharp\SKImageFilter $displacement, \SkiaSharp\SKImageFilter $input)
     * @method \SkiaSharp\SKImageFilter CreateDisplacementMapEffect(\SkiaSharp\SKColorChannel $xChannelSelector, \SkiaSharp\SKColorChannel $yChannelSelector, float $scale, \SkiaSharp\SKImageFilter $displacement, \SkiaSharp\SKImageFilter $input, \SkiaSharp\SKRect $cropRect)
     * @method \SkiaSharp\SKImageFilter CreateDisplacementMapEffect(\SkiaSharp\SKColorChannel $xChannelSelector, \SkiaSharp\SKColorChannel $yChannelSelector, float $scale, \SkiaSharp\SKImageFilter $displacement, \SkiaSharp\SKImageFilter $input, \SkiaSharp\SKImageFilter\CropRect $cropRect)
     * @method \SkiaSharp\SKImageFilter CreateDropShadow(float $dx, float $dy, float $sigmaX, float $sigmaY, \SkiaSharp\SKColor $color, \SkiaSharp\SKDropShadowImageFilterShadowMode $shadowMode, \SkiaSharp\SKImageFilter $input, \SkiaSharp\SKImageFilter\CropRect $cropRect)
     * @method \SkiaSharp\SKImageFilter CreateDropShadow(float $dx, float $dy, float $sigmaX, float $sigmaY, \SkiaSharp\SKColor $color, \SkiaSharp\SKImageFilter $input)
     * @method \SkiaSharp\SKImageFilter CreateDropShadow(float $dx, float $dy, float $sigmaX, float $sigmaY, \SkiaSharp\SKColor $color, \SkiaSharp\SKImageFilter $input, \SkiaSharp\SKRect $cropRect)
     * @method \SkiaSharp\SKImageFilter CreateDropShadow(float $dx, float $dy, float $sigmaX, float $sigmaY, \SkiaSharp\SKColor $color, \SkiaSharp\SKImageFilter $input, \SkiaSharp\SKImageFilter\CropRect $cropRect)
     * @method \SkiaSharp\SKImageFilter CreateDropShadowOnly(float $dx, float $dy, float $sigmaX, float $sigmaY, \SkiaSharp\SKColor $color, \SkiaSharp\SKImageFilter $input)
     * @method \SkiaSharp\SKImageFilter CreateDropShadowOnly(float $dx, float $dy, float $sigmaX, float $sigmaY, \SkiaSharp\SKColor $color, \SkiaSharp\SKImageFilter $input, \SkiaSharp\SKRect $cropRect)
     * @method \SkiaSharp\SKImageFilter CreateDropShadowOnly(float $dx, float $dy, float $sigmaX, float $sigmaY, \SkiaSharp\SKColor $color, \SkiaSharp\SKImageFilter $input, \SkiaSharp\SKImageFilter\CropRect $cropRect)
     * @method \SkiaSharp\SKImageFilter CreateDistantLitDiffuse(\SkiaSharp\SKPoint3 $direction, \SkiaSharp\SKColor $lightColor, float $surfaceScale, float $kd, \SkiaSharp\SKImageFilter $input)
     * @method \SkiaSharp\SKImageFilter CreateDistantLitDiffuse(\SkiaSharp\SKPoint3 $direction, \SkiaSharp\SKColor $lightColor, float $surfaceScale, float $kd, \SkiaSharp\SKImageFilter $input, \SkiaSharp\SKRect $cropRect)
     * @method \SkiaSharp\SKImageFilter CreateDistantLitDiffuse(\SkiaSharp\SKPoint3 $direction, \SkiaSharp\SKColor $lightColor, float $surfaceScale, float $kd, \SkiaSharp\SKImageFilter $input, \SkiaSharp\SKImageFilter\CropRect $cropRect)
     * @method \SkiaSharp\SKImageFilter CreatePointLitDiffuse(\SkiaSharp\SKPoint3 $location, \SkiaSharp\SKColor $lightColor, float $surfaceScale, float $kd, \SkiaSharp\SKImageFilter $input)
     * @method \SkiaSharp\SKImageFilter CreatePointLitDiffuse(\SkiaSharp\SKPoint3 $location, \SkiaSharp\SKColor $lightColor, float $surfaceScale, float $kd, \SkiaSharp\SKImageFilter $input, \SkiaSharp\SKRect $cropRect)
     * @method \SkiaSharp\SKImageFilter CreatePointLitDiffuse(\SkiaSharp\SKPoint3 $location, \SkiaSharp\SKColor $lightColor, float $surfaceScale, float $kd, \SkiaSharp\SKImageFilter $input, \SkiaSharp\SKImageFilter\CropRect $cropRect)
     * @method \SkiaSharp\SKImageFilter CreateSpotLitDiffuse(\SkiaSharp\SKPoint3 $location, \SkiaSharp\SKPoint3 $target, float $specularExponent, float $cutoffAngle, \SkiaSharp\SKColor $lightColor, float $surfaceScale, float $kd, \SkiaSharp\SKImageFilter $input)
     * @method \SkiaSharp\SKImageFilter CreateSpotLitDiffuse(\SkiaSharp\SKPoint3 $location, \SkiaSharp\SKPoint3 $target, float $specularExponent, float $cutoffAngle, \SkiaSharp\SKColor $lightColor, float $surfaceScale, float $kd, \SkiaSharp\SKImageFilter $input, \SkiaSharp\SKRect $cropRect)
     * @method \SkiaSharp\SKImageFilter CreateSpotLitDiffuse(\SkiaSharp\SKPoint3 $location, \SkiaSharp\SKPoint3 $target, float $specularExponent, float $cutoffAngle, \SkiaSharp\SKColor $lightColor, float $surfaceScale, float $kd, \SkiaSharp\SKImageFilter $input, \SkiaSharp\SKImageFilter\CropRect $cropRect)
     * @method \SkiaSharp\SKImageFilter CreateDistantLitSpecular(\SkiaSharp\SKPoint3 $direction, \SkiaSharp\SKColor $lightColor, float $surfaceScale, float $ks, float $shininess, \SkiaSharp\SKImageFilter $input)
     * @method \SkiaSharp\SKImageFilter CreateDistantLitSpecular(\SkiaSharp\SKPoint3 $direction, \SkiaSharp\SKColor $lightColor, float $surfaceScale, float $ks, float $shininess, \SkiaSharp\SKImageFilter $input, \SkiaSharp\SKRect $cropRect)
     * @method \SkiaSharp\SKImageFilter CreateDistantLitSpecular(\SkiaSharp\SKPoint3 $direction, \SkiaSharp\SKColor $lightColor, float $surfaceScale, float $ks, float $shininess, \SkiaSharp\SKImageFilter $input, \SkiaSharp\SKImageFilter\CropRect $cropRect)
     * @method \SkiaSharp\SKImageFilter CreatePointLitSpecular(\SkiaSharp\SKPoint3 $location, \SkiaSharp\SKColor $lightColor, float $surfaceScale, float $ks, float $shininess, \SkiaSharp\SKImageFilter $input)
     * @method \SkiaSharp\SKImageFilter CreatePointLitSpecular(\SkiaSharp\SKPoint3 $location, \SkiaSharp\SKColor $lightColor, float $surfaceScale, float $ks, float $shininess, \SkiaSharp\SKImageFilter $input, \SkiaSharp\SKRect $cropRect)
     * @method \SkiaSharp\SKImageFilter CreatePointLitSpecular(\SkiaSharp\SKPoint3 $location, \SkiaSharp\SKColor $lightColor, float $surfaceScale, float $ks, float $shininess, \SkiaSharp\SKImageFilter $input, \SkiaSharp\SKImageFilter\CropRect $cropRect)
     * @method \SkiaSharp\SKImageFilter CreateSpotLitSpecular(\SkiaSharp\SKPoint3 $location, \SkiaSharp\SKPoint3 $target, float $specularExponent, float $cutoffAngle, \SkiaSharp\SKColor $lightColor, float $surfaceScale, float $ks, float $shininess, \SkiaSharp\SKImageFilter $input)
     * @method \SkiaSharp\SKImageFilter CreateSpotLitSpecular(\SkiaSharp\SKPoint3 $location, \SkiaSharp\SKPoint3 $target, float $specularExponent, float $cutoffAngle, \SkiaSharp\SKColor $lightColor, float $surfaceScale, float $ks, float $shininess, \SkiaSharp\SKImageFilter $input, \SkiaSharp\SKRect $cropRect)
     * @method \SkiaSharp\SKImageFilter CreateSpotLitSpecular(\SkiaSharp\SKPoint3 $location, \SkiaSharp\SKPoint3 $target, float $specularExponent, float $cutoffAngle, \SkiaSharp\SKColor $lightColor, float $surfaceScale, float $ks, float $shininess, \SkiaSharp\SKImageFilter $input, \SkiaSharp\SKImageFilter\CropRect $cropRect)
     * @method \SkiaSharp\SKImageFilter CreateMagnifier(\SkiaSharp\SKRect $src, float $inset, \SkiaSharp\SKImageFilter $input)
     * @method \SkiaSharp\SKImageFilter CreateMagnifier(\SkiaSharp\SKRect $src, float $inset, \SkiaSharp\SKImageFilter $input, \SkiaSharp\SKRect $cropRect)
     * @method \SkiaSharp\SKImageFilter CreateMagnifier(\SkiaSharp\SKRect $src, float $inset, \SkiaSharp\SKImageFilter $input, \SkiaSharp\SKImageFilter\CropRect $cropRect)
     * @method \SkiaSharp\SKImageFilter CreateMatrixConvolution(\SkiaSharp\SKSizeI $kernelSize, array $kernel, float $gain, float $bias, \SkiaSharp\SKPointI $kernelOffset, \SkiaSharp\SKShaderTileMode $tileMode, bool $convolveAlpha, \SkiaSharp\SKImageFilter $input, \SkiaSharp\SKImageFilter\CropRect $cropRect)
     * @method \SkiaSharp\SKImageFilter CreateMerge(\SkiaSharp\SKImageFilter $first, \SkiaSharp\SKImageFilter $second, \SkiaSharp\SKBlendMode $mode, \SkiaSharp\SKImageFilter\CropRect $cropRect)
     * @method \SkiaSharp\SKImageFilter CreateMerge(\SkiaSharp\SKImageFilter $first, \SkiaSharp\SKImageFilter $second, \SkiaSharp\SKRect $cropRect)
     * @method \SkiaSharp\SKImageFilter CreateMerge(\SkiaSharp\SKImageFilter $first, \SkiaSharp\SKImageFilter $second, \SkiaSharp\SKImageFilter\CropRect $cropRect)
     * @method \SkiaSharp\SKImageFilter CreateMerge(array $filters, array $modes, \SkiaSharp\SKImageFilter\CropRect $cropRect)
     * @method \SkiaSharp\SKImageFilter CreateMerge(array $filters, \SkiaSharp\SKImageFilter\CropRect $cropRect)
     * @method \SkiaSharp\SKImageFilter CreateDilate(int $radiusX, int $radiusY, \SkiaSharp\SKImageFilter $input, \SkiaSharp\SKImageFilter\CropRect $cropRect)
     * @method \SkiaSharp\SKImageFilter CreateDilate(float $radiusX, float $radiusY, \SkiaSharp\SKImageFilter $input)
     * @method \SkiaSharp\SKImageFilter CreateDilate(float $radiusX, float $radiusY, \SkiaSharp\SKImageFilter $input, \SkiaSharp\SKRect $cropRect)
     * @method \SkiaSharp\SKImageFilter CreateDilate(float $radiusX, float $radiusY, \SkiaSharp\SKImageFilter $input, \SkiaSharp\SKImageFilter\CropRect $cropRect)
     * @method \SkiaSharp\SKImageFilter CreateErode(int $radiusX, int $radiusY, \SkiaSharp\SKImageFilter $input, \SkiaSharp\SKImageFilter\CropRect $cropRect)
     * @method \SkiaSharp\SKImageFilter CreateErode(float $radiusX, float $radiusY, \SkiaSharp\SKImageFilter $input)
     * @method \SkiaSharp\SKImageFilter CreateErode(float $radiusX, float $radiusY, \SkiaSharp\SKImageFilter $input, \SkiaSharp\SKRect $cropRect)
     * @method \SkiaSharp\SKImageFilter CreateErode(float $radiusX, float $radiusY, \SkiaSharp\SKImageFilter $input, \SkiaSharp\SKImageFilter\CropRect $cropRect)
     * @method \SkiaSharp\SKImageFilter CreateOffset(float $radiusX, float $radiusY, \SkiaSharp\SKImageFilter $input)
     * @method \SkiaSharp\SKImageFilter CreateOffset(float $radiusX, float $radiusY, \SkiaSharp\SKImageFilter $input, \SkiaSharp\SKRect $cropRect)
     * @method \SkiaSharp\SKImageFilter CreateOffset(float $dx, float $dy, \SkiaSharp\SKImageFilter $input, \SkiaSharp\SKImageFilter\CropRect $cropRect)
     * @method \SkiaSharp\SKImageFilter CreatePicture(\SkiaSharp\SKPicture $picture, \SkiaSharp\SKRect $cropRect)
     * @method \SkiaSharp\SKImageFilter CreateTile(\SkiaSharp\SKRect $src, \SkiaSharp\SKRect $dst, \SkiaSharp\SKImageFilter $input)
     * @method \SkiaSharp\SKImageFilter CreateBlendMode(\SkiaSharp\SKBlendMode $mode, \SkiaSharp\SKImageFilter $background, \SkiaSharp\SKImageFilter $foreground)
     * @method \SkiaSharp\SKImageFilter CreateBlendMode(\SkiaSharp\SKBlendMode $mode, \SkiaSharp\SKImageFilter $background, \SkiaSharp\SKImageFilter $foreground, \SkiaSharp\SKRect $cropRect)
     * @method \SkiaSharp\SKImageFilter CreateBlendMode(\SkiaSharp\SKBlendMode $mode, \SkiaSharp\SKImageFilter $background, \SkiaSharp\SKImageFilter $foreground, \SkiaSharp\SKImageFilter\CropRect $cropRect)
     * @method \SkiaSharp\SKImageFilter CreateArithmetic(float $k1, float $k2, float $k3, float $k4, bool $enforcePMColor, \SkiaSharp\SKImageFilter $background, \SkiaSharp\SKImageFilter $foreground, \SkiaSharp\SKRect $cropRect)
     * @method \SkiaSharp\SKImageFilter CreateArithmetic(float $k1, float $k2, float $k3, float $k4, bool $enforcePMColor, \SkiaSharp\SKImageFilter $background, \SkiaSharp\SKImageFilter $foreground, \SkiaSharp\SKImageFilter\CropRect $cropRect)
     * @method \SkiaSharp\SKImageFilter CreateImage(\SkiaSharp\SKImage $image, \SkiaSharp\SKRect $src, \SkiaSharp\SKRect $dst, \SkiaSharp\SKFilterQuality $filterQuality)
     * @method \SkiaSharp\SKImageFilter CreatePaint(\SkiaSharp\SKPaint $paint, \SkiaSharp\SKRect $cropRect)
     * @method \SkiaSharp\SKImageFilter CreatePaint(\SkiaSharp\SKPaint $paint, \SkiaSharp\SKImageFilter\CropRect $cropRect)
     * @method \SkiaSharp\SKImageFilter CreateShader(\SkiaSharp\SKShader $shader, bool $dither)
     * @method \SkiaSharp\SKImageFilter CreateShader(\SkiaSharp\SKShader $shader, bool $dither, \SkiaSharp\SKRect $cropRect)
     * @method \SkiaSharp\SKImageFilter CreateShader(\SkiaSharp\SKShader $shader, bool $dither, \SkiaSharp\SKImageFilter\CropRect $cropRect)
     */
    /**
     * @param \SkiaSharp\SKMatrix $matrix
     * @return \SkiaSharp\SKImageFilter
     */
    public static function CreateMatrix($matrix) {}

    /**
     * @param \SkiaSharp\SKRegion $region
     * @param float $innerThreshold
     * @param float $outerThreshold
     * @return \SkiaSharp\SKImageFilter
     */
    public static function CreateAlphaThreshold($region, $innerThreshold, $outerThreshold) {}

    /**
     * @param float $sigmaX
     * @param float $sigmaY
     * @return \SkiaSharp\SKImageFilter
     */
    public static function CreateBlur($sigmaX, $sigmaY) {}

    /**
     * @param \SkiaSharp\SKColorFilter $cf
     * @return \SkiaSharp\SKImageFilter
     */
    public static function CreateColorFilter($cf) {}

    /**
     * Creates an image filter, whose effect is to first apply the inner filter and then apply the outer filter to the result of the inner.
     * @param \SkiaSharp\SKImageFilter $outer The outer (second) filter to apply.
     * @param \SkiaSharp\SKImageFilter $inner The inner (first) filter to apply.
     * @return \SkiaSharp\SKImageFilter Returns the new , or null on error.
     */
    public static function CreateCompose($outer, $inner) {}

    /**
     * @param \SkiaSharp\SKColorChannel $xChannelSelector
     * @param \SkiaSharp\SKColorChannel $yChannelSelector
     * @param float $scale
     * @param \SkiaSharp\SKImageFilter $displacement
     * @return \SkiaSharp\SKImageFilter
     */
    public static function CreateDisplacementMapEffect($xChannelSelector, $yChannelSelector, $scale, $displacement) {}

    /**
     * @param float $dx
     * @param float $dy
     * @param float $sigmaX
     * @param float $sigmaY
     * @param \SkiaSharp\SKColor $color
     * @return \SkiaSharp\SKImageFilter
     */
    public static function CreateDropShadow($dx, $dy, $sigmaX, $sigmaY, $color) {}

    /**
     * @param float $dx
     * @param float $dy
     * @param float $sigmaX
     * @param float $sigmaY
     * @param \SkiaSharp\SKColor $color
     * @return \SkiaSharp\SKImageFilter
     */
    public static function CreateDropShadowOnly($dx, $dy, $sigmaX, $sigmaY, $color) {}

    /**
     * @param \SkiaSharp\SKPoint3 $direction
     * @param \SkiaSharp\SKColor $lightColor
     * @param float $surfaceScale
     * @param float $kd
     * @return \SkiaSharp\SKImageFilter
     */
    public static function CreateDistantLitDiffuse($direction, $lightColor, $surfaceScale, $kd) {}

    /**
     * @param \SkiaSharp\SKPoint3 $location
     * @param \SkiaSharp\SKColor $lightColor
     * @param float $surfaceScale
     * @param float $kd
     * @return \SkiaSharp\SKImageFilter
     */
    public static function CreatePointLitDiffuse($location, $lightColor, $surfaceScale, $kd) {}

    /**
     * @param \SkiaSharp\SKPoint3 $location
     * @param \SkiaSharp\SKPoint3 $target
     * @param float $specularExponent
     * @param float $cutoffAngle
     * @param \SkiaSharp\SKColor $lightColor
     * @param float $surfaceScale
     * @param float $kd
     * @return \SkiaSharp\SKImageFilter
     */
    public static function CreateSpotLitDiffuse($location, $target, $specularExponent, $cutoffAngle, $lightColor, $surfaceScale, $kd) {}

    /**
     * @param \SkiaSharp\SKPoint3 $direction
     * @param \SkiaSharp\SKColor $lightColor
     * @param float $surfaceScale
     * @param float $ks
     * @param float $shininess
     * @return \SkiaSharp\SKImageFilter
     */
    public static function CreateDistantLitSpecular($direction, $lightColor, $surfaceScale, $ks, $shininess) {}

    /**
     * @param \SkiaSharp\SKPoint3 $location
     * @param \SkiaSharp\SKColor $lightColor
     * @param float $surfaceScale
     * @param float $ks
     * @param float $shininess
     * @return \SkiaSharp\SKImageFilter
     */
    public static function CreatePointLitSpecular($location, $lightColor, $surfaceScale, $ks, $shininess) {}

    /**
     * @param \SkiaSharp\SKPoint3 $location
     * @param \SkiaSharp\SKPoint3 $target
     * @param float $specularExponent
     * @param float $cutoffAngle
     * @param \SkiaSharp\SKColor $lightColor
     * @param float $surfaceScale
     * @param float $ks
     * @param float $shininess
     * @return \SkiaSharp\SKImageFilter
     */
    public static function CreateSpotLitSpecular($location, $target, $specularExponent, $cutoffAngle, $lightColor, $surfaceScale, $ks, $shininess) {}

    /**
     * @param \SkiaSharp\SKRect $src
     * @param float $inset
     * @return \SkiaSharp\SKImageFilter
     */
    public static function CreateMagnifier($src, $inset) {}

    /**
     * @param \SkiaSharp\SKSizeI $kernelSize
     * @param array $kernel
     * @param float $gain
     * @param float $bias
     * @param \SkiaSharp\SKPointI $kernelOffset
     * @param \SkiaSharp\SKMatrixConvolutionTileMode $tileMode
     * @param bool $convolveAlpha
     * @param \SkiaSharp\SKImageFilter $input
     * @param \SkiaSharp\SKImageFilter\CropRect $cropRect
     * @return \SkiaSharp\SKImageFilter
     */
    public static function CreateMatrixConvolution($kernelSize, $kernel, $gain, $bias, $kernelOffset, $tileMode, $convolveAlpha, $input = null, $cropRect = null) {}

    /**
     * @param \SkiaSharp\SKImageFilter $first
     * @param \SkiaSharp\SKImageFilter $second
     * @return \SkiaSharp\SKImageFilter
     */
    public static function CreateMerge($first, $second) {}

    /**
     * @param float $radiusX
     * @param float $radiusY
     * @return \SkiaSharp\SKImageFilter
     */
    public static function CreateDilate($radiusX, $radiusY) {}

    /**
     * @param float $radiusX
     * @param float $radiusY
     * @return \SkiaSharp\SKImageFilter
     */
    public static function CreateErode($radiusX, $radiusY) {}

    /**
     * @param float $radiusX
     * @param float $radiusY
     * @return \SkiaSharp\SKImageFilter
     */
    public static function CreateOffset($radiusX, $radiusY) {}

    /**
     * Creates an image filter that draws a picture.
     * @param \SkiaSharp\SKPicture $picture The picture to draw.
     * @return \SkiaSharp\SKImageFilter Returns the new , or null on error.
     */
    public static function CreatePicture($picture) {}

    /**
     * @param \SkiaSharp\SKRect $src
     * @param \SkiaSharp\SKRect $dst
     * @return \SkiaSharp\SKImageFilter
     */
    public static function CreateTile($src, $dst) {}

    /**
     * @param \SkiaSharp\SKBlendMode $mode
     * @param \SkiaSharp\SKImageFilter $background
     * @return \SkiaSharp\SKImageFilter
     */
    public static function CreateBlendMode($mode, $background) {}

    /**
     * @param float $k1
     * @param float $k2
     * @param float $k3
     * @param float $k4
     * @param bool $enforcePMColor
     * @param \SkiaSharp\SKImageFilter $background
     * @param \SkiaSharp\SKImageFilter $foreground
     * @return \SkiaSharp\SKImageFilter
     */
    public static function CreateArithmetic($k1, $k2, $k3, $k4, $enforcePMColor, $background, $foreground) {}

    /**
     * Creates an image filter that draws an image.
     * @param \SkiaSharp\SKImage $image The image to draw.
     * @return \SkiaSharp\SKImageFilter Returns the new , or null on error.
     */
    public static function CreateImage($image) {}

    /**
     * @param \SkiaSharp\SKPaint $paint
     * @return \SkiaSharp\SKImageFilter
     */
    public static function CreatePaint($paint) {}

    /**
     * @param \SkiaSharp\SKShader $shader
     * @return \SkiaSharp\SKImageFilter
     */
    public static function CreateShader($shader) {}

    /**
     * @return \System\IntPtr
     */
    public function get_Handle() {}

}
