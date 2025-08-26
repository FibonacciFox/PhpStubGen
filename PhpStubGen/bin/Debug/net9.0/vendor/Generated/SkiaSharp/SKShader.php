<?php
declare(strict_types=1);

namespace SkiaSharp;

/**
 * Stub generated from .NET type SkiaSharp.SKShader
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Shaders specify the source color(s) for what is being drawn in the .
 */
class SKShader extends \SkiaSharp\SKObject implements \SkiaSharp\ISKReferenceCounted
{
    /**
     * @method \SkiaSharp\SKShader CreateColor(\SkiaSharp\SKColorF $color, \SkiaSharp\SKColorSpace $colorspace)
     * @method \SkiaSharp\SKShader CreateBitmap(\SkiaSharp\SKBitmap $src, \SkiaSharp\SKShaderTileMode $tmx, \SkiaSharp\SKShaderTileMode $tmy)
     * @method \SkiaSharp\SKShader CreateBitmap(\SkiaSharp\SKBitmap $src, \SkiaSharp\SKShaderTileMode $tmx, \SkiaSharp\SKShaderTileMode $tmy, \SkiaSharp\SKMatrix $localMatrix)
     * @method \SkiaSharp\SKShader CreateImage(\SkiaSharp\SKImage $src, \SkiaSharp\SKShaderTileMode $tmx, \SkiaSharp\SKShaderTileMode $tmy)
     * @method \SkiaSharp\SKShader CreateImage(\SkiaSharp\SKImage $src, \SkiaSharp\SKShaderTileMode $tmx, \SkiaSharp\SKShaderTileMode $tmy, \SkiaSharp\SKMatrix $localMatrix)
     * @method \SkiaSharp\SKShader CreatePicture(\SkiaSharp\SKPicture $src, \SkiaSharp\SKShaderTileMode $tmx, \SkiaSharp\SKShaderTileMode $tmy)
     * @method \SkiaSharp\SKShader CreatePicture(\SkiaSharp\SKPicture $src, \SkiaSharp\SKShaderTileMode $tmx, \SkiaSharp\SKShaderTileMode $tmy, \SkiaSharp\SKRect $tile)
     * @method \SkiaSharp\SKShader CreatePicture(\SkiaSharp\SKPicture $src, \SkiaSharp\SKShaderTileMode $tmx, \SkiaSharp\SKShaderTileMode $tmy, \SkiaSharp\SKMatrix $localMatrix, \SkiaSharp\SKRect $tile)
     * @method \SkiaSharp\SKShader CreateLinearGradient(\SkiaSharp\SKPoint $start, \SkiaSharp\SKPoint $end, array $colors, array $colorPos, \SkiaSharp\SKShaderTileMode $mode)
     * @method \SkiaSharp\SKShader CreateLinearGradient(\SkiaSharp\SKPoint $start, \SkiaSharp\SKPoint $end, array $colors, array $colorPos, \SkiaSharp\SKShaderTileMode $mode, \SkiaSharp\SKMatrix $localMatrix)
     * @method \SkiaSharp\SKShader CreateLinearGradient(\SkiaSharp\SKPoint $start, \SkiaSharp\SKPoint $end, array $colors, \SkiaSharp\SKColorSpace $colorspace, \SkiaSharp\SKShaderTileMode $mode)
     * @method \SkiaSharp\SKShader CreateLinearGradient(\SkiaSharp\SKPoint $start, \SkiaSharp\SKPoint $end, array $colors, \SkiaSharp\SKColorSpace $colorspace, array $colorPos, \SkiaSharp\SKShaderTileMode $mode)
     * @method \SkiaSharp\SKShader CreateLinearGradient(\SkiaSharp\SKPoint $start, \SkiaSharp\SKPoint $end, array $colors, \SkiaSharp\SKColorSpace $colorspace, array $colorPos, \SkiaSharp\SKShaderTileMode $mode, \SkiaSharp\SKMatrix $localMatrix)
     * @method \SkiaSharp\SKShader CreateRadialGradient(\SkiaSharp\SKPoint $center, float $radius, array $colors, array $colorPos, \SkiaSharp\SKShaderTileMode $mode)
     * @method \SkiaSharp\SKShader CreateRadialGradient(\SkiaSharp\SKPoint $center, float $radius, array $colors, array $colorPos, \SkiaSharp\SKShaderTileMode $mode, \SkiaSharp\SKMatrix $localMatrix)
     * @method \SkiaSharp\SKShader CreateRadialGradient(\SkiaSharp\SKPoint $center, float $radius, array $colors, \SkiaSharp\SKColorSpace $colorspace, \SkiaSharp\SKShaderTileMode $mode)
     * @method \SkiaSharp\SKShader CreateRadialGradient(\SkiaSharp\SKPoint $center, float $radius, array $colors, \SkiaSharp\SKColorSpace $colorspace, array $colorPos, \SkiaSharp\SKShaderTileMode $mode)
     * @method \SkiaSharp\SKShader CreateRadialGradient(\SkiaSharp\SKPoint $center, float $radius, array $colors, \SkiaSharp\SKColorSpace $colorspace, array $colorPos, \SkiaSharp\SKShaderTileMode $mode, \SkiaSharp\SKMatrix $localMatrix)
     * @method \SkiaSharp\SKShader CreateSweepGradient(\SkiaSharp\SKPoint $center, array $colors, array $colorPos)
     * @method \SkiaSharp\SKShader CreateSweepGradient(\SkiaSharp\SKPoint $center, array $colors, array $colorPos, \SkiaSharp\SKMatrix $localMatrix)
     * @method \SkiaSharp\SKShader CreateSweepGradient(\SkiaSharp\SKPoint $center, array $colors, \SkiaSharp\SKShaderTileMode $tileMode, float $startAngle, float $endAngle)
     * @method \SkiaSharp\SKShader CreateSweepGradient(\SkiaSharp\SKPoint $center, array $colors, array $colorPos, \SkiaSharp\SKShaderTileMode $tileMode, float $startAngle, float $endAngle)
     * @method \SkiaSharp\SKShader CreateSweepGradient(\SkiaSharp\SKPoint $center, array $colors, array $colorPos, \SkiaSharp\SKShaderTileMode $tileMode, float $startAngle, float $endAngle, \SkiaSharp\SKMatrix $localMatrix)
     * @method \SkiaSharp\SKShader CreateSweepGradient(\SkiaSharp\SKPoint $center, array $colors, \SkiaSharp\SKColorSpace $colorspace)
     * @method \SkiaSharp\SKShader CreateSweepGradient(\SkiaSharp\SKPoint $center, array $colors, \SkiaSharp\SKColorSpace $colorspace, array $colorPos)
     * @method \SkiaSharp\SKShader CreateSweepGradient(\SkiaSharp\SKPoint $center, array $colors, \SkiaSharp\SKColorSpace $colorspace, array $colorPos, \SkiaSharp\SKMatrix $localMatrix)
     * @method \SkiaSharp\SKShader CreateSweepGradient(\SkiaSharp\SKPoint $center, array $colors, \SkiaSharp\SKColorSpace $colorspace, \SkiaSharp\SKShaderTileMode $tileMode, float $startAngle, float $endAngle)
     * @method \SkiaSharp\SKShader CreateSweepGradient(\SkiaSharp\SKPoint $center, array $colors, \SkiaSharp\SKColorSpace $colorspace, array $colorPos, \SkiaSharp\SKShaderTileMode $tileMode, float $startAngle, float $endAngle)
     * @method \SkiaSharp\SKShader CreateSweepGradient(\SkiaSharp\SKPoint $center, array $colors, \SkiaSharp\SKColorSpace $colorspace, array $colorPos, \SkiaSharp\SKShaderTileMode $tileMode, float $startAngle, float $endAngle, \SkiaSharp\SKMatrix $localMatrix)
     * @method \SkiaSharp\SKShader CreateTwoPointConicalGradient(\SkiaSharp\SKPoint $start, float $startRadius, \SkiaSharp\SKPoint $end, float $endRadius, array $colors, array $colorPos, \SkiaSharp\SKShaderTileMode $mode)
     * @method \SkiaSharp\SKShader CreateTwoPointConicalGradient(\SkiaSharp\SKPoint $start, float $startRadius, \SkiaSharp\SKPoint $end, float $endRadius, array $colors, array $colorPos, \SkiaSharp\SKShaderTileMode $mode, \SkiaSharp\SKMatrix $localMatrix)
     * @method \SkiaSharp\SKShader CreateTwoPointConicalGradient(\SkiaSharp\SKPoint $start, float $startRadius, \SkiaSharp\SKPoint $end, float $endRadius, array $colors, \SkiaSharp\SKColorSpace $colorspace, \SkiaSharp\SKShaderTileMode $mode)
     * @method \SkiaSharp\SKShader CreateTwoPointConicalGradient(\SkiaSharp\SKPoint $start, float $startRadius, \SkiaSharp\SKPoint $end, float $endRadius, array $colors, \SkiaSharp\SKColorSpace $colorspace, array $colorPos, \SkiaSharp\SKShaderTileMode $mode)
     * @method \SkiaSharp\SKShader CreateTwoPointConicalGradient(\SkiaSharp\SKPoint $start, float $startRadius, \SkiaSharp\SKPoint $end, float $endRadius, array $colors, \SkiaSharp\SKColorSpace $colorspace, array $colorPos, \SkiaSharp\SKShaderTileMode $mode, \SkiaSharp\SKMatrix $localMatrix)
     * @method \SkiaSharp\SKShader CreatePerlinNoiseFractalNoise(float $baseFrequencyX, float $baseFrequencyY, int $numOctaves, float $seed, \SkiaSharp\SKPointI $tileSize)
     * @method \SkiaSharp\SKShader CreatePerlinNoiseFractalNoise(float $baseFrequencyX, float $baseFrequencyY, int $numOctaves, float $seed, \SkiaSharp\SKSizeI $tileSize)
     * @method \SkiaSharp\SKShader CreatePerlinNoiseTurbulence(float $baseFrequencyX, float $baseFrequencyY, int $numOctaves, float $seed, \SkiaSharp\SKPointI $tileSize)
     * @method \SkiaSharp\SKShader CreatePerlinNoiseTurbulence(float $baseFrequencyX, float $baseFrequencyY, int $numOctaves, float $seed, \SkiaSharp\SKSizeI $tileSize)
     * @method \SkiaSharp\SKShader CreateCompose(\SkiaSharp\SKShader $shaderA, \SkiaSharp\SKShader $shaderB, \SkiaSharp\SKBlendMode $mode)
     */
    /**
     * To be added.
     * @param \SkiaSharp\SKColorFilter $filter To be added.
     * @return \SkiaSharp\SKShader To be added.
     */
    public function WithColorFilter($filter) {}

    /**
     * To be added.
     * @param \SkiaSharp\SKMatrix $localMatrix To be added.
     * @return \SkiaSharp\SKShader To be added.
     */
    public function WithLocalMatrix($localMatrix) {}

    /**
     * Creates a new "empty" shader that will not draw anything.
     * @return \SkiaSharp\SKShader Returns a new , or an empty shader on error. This function never returns null.
     */
    public static function CreateEmpty() {}

    /**
     * Creates a new shader that just draws the specified color.
     * @param \SkiaSharp\SKColor $color The color to paint.
     * @return \SkiaSharp\SKShader Returns a new , or an empty shader on error. This function never returns null.
     */
    public static function CreateColor($color) {}

    /**
     * Creates a new shader that will draw with the specified bitmap.
     * @param \SkiaSharp\SKBitmap $src The bitmap to use inside the shader.
     * @return \SkiaSharp\SKShader Returns a new , or an empty shader on error. This function never returns null.
     */
    public static function CreateBitmap($src) {}

    /**
     * To be added.
     * @param \SkiaSharp\SKImage $src To be added.
     * @return \SkiaSharp\SKShader To be added.
     */
    public static function CreateImage($src) {}

    /**
     * To be added.
     * @param \SkiaSharp\SKPicture $src To be added.
     * @return \SkiaSharp\SKShader To be added.
     */
    public static function CreatePicture($src) {}

    /**
     * Creates a shader that generates a linear gradient between the two specified points.
     * @param \SkiaSharp\SKPoint $start The start point for the gradient.
     * @param \SkiaSharp\SKPoint $end The end point for the gradient.
     * @param array $colors The array colors to be distributed between the two points.
     * @param \SkiaSharp\SKShaderTileMode $mode The tiling mode.
     * @return \SkiaSharp\SKShader Returns a new , or an empty shader on error. This function never returns null.
     */
    public static function CreateLinearGradient($start, $end, $colors, $mode) {}

    /**
     * Creates a shader that generates a radial gradient given the center and radius.
     * @param \SkiaSharp\SKPoint $center The center of the circle for this gradient.
     * @param float $radius The positive radius of the circle for this gradient.
     * @param array $colors The array colors to be distributed between the center and edge of the circle.
     * @param \SkiaSharp\SKShaderTileMode $mode The tiling mode.
     * @return \SkiaSharp\SKShader Returns a new , or an empty shader on error. This function never returns null.
     */
    public static function CreateRadialGradient($center, $radius, $colors, $mode) {}

    /**
     * Creates a shader that generates a sweep gradient given a center.
     * @param \SkiaSharp\SKPoint $center The coordinates of the center of the sweep.
     * @param array $colors The array colors to be distributed around the center.
     * @return \SkiaSharp\SKShader Returns a new , or an empty shader on error. This function never returns null.
     */
    public static function CreateSweepGradient($center, $colors) {}

    /**
     * Creates a shader that generates a conical gradient given two circles.
     * @param \SkiaSharp\SKPoint $start The coordinates for the starting point.
     * @param float $startRadius The radius at the starting point.
     * @param \SkiaSharp\SKPoint $end The coordinates for the end point.
     * @param float $endRadius The radius at the end point.
     * @param array $colors The array colors to be distributed between the two points.
     * @param \SkiaSharp\SKShaderTileMode $mode The tiling mode.
     * @return \SkiaSharp\SKShader Returns a new , or null on error.
     */
    public static function CreateTwoPointConicalGradient($start, $startRadius, $end, $endRadius, $colors, $mode) {}

    /**
     * Creates a new shader that draws Perlin fractal noise.
     * @param float $baseFrequencyX The frequency in the x-direction in the range of 0..1.
     * @param float $baseFrequencyY The frequency in the y-direction in the range of 0..1.
     * @param int $numOctaves The number of octaves, usually fairly small.
     * @param float $seed The randomization seed.
     * @return \SkiaSharp\SKShader Returns a new , or an empty shader on error. This function never returns null.
     */
    public static function CreatePerlinNoiseFractalNoise($baseFrequencyX, $baseFrequencyY, $numOctaves, $seed) {}

    /**
     * To be added.
     * @param float $baseFrequencyX To be added.
     * @param float $baseFrequencyY To be added.
     * @param int $numOctaves To be added.
     * @param float $z To be added.
     * @return \SkiaSharp\SKShader To be added.
     */
    public static function CreatePerlinNoiseImprovedNoise($baseFrequencyX, $baseFrequencyY, $numOctaves, $z) {}

    /**
     * Creates a new shader that draws Perlin turbulence noise.
     * @param float $baseFrequencyX The frequency in the x-direction in the range of 0..1.
     * @param float $baseFrequencyY The frequency in the y-direction in the range of 0..1.
     * @param int $numOctaves The number of octaves, usually fairly small.
     * @param float $seed The randomization seed.
     * @return \SkiaSharp\SKShader Returns a new , or an empty shader on error. This function never returns null.
     */
    public static function CreatePerlinNoiseTurbulence($baseFrequencyX, $baseFrequencyY, $numOctaves, $seed) {}

    /**
     * Create a new compose shader, which combines two shaders by the  blend mode.
     * @param \SkiaSharp\SKShader $shaderA The colors from this shader are seen as the destination by the blend mode.
     * @param \SkiaSharp\SKShader $shaderB The colors from this shader are seen as the source by the blend mode.
     * @return \SkiaSharp\SKShader Returns a new , or an empty shader on error. This function never returns null.
     */
    public static function CreateCompose($shaderA, $shaderB) {}

    /**
     * To be added.
     * @param float $weight To be added.
     * @param \SkiaSharp\SKShader $dst To be added.
     * @param \SkiaSharp\SKShader $src To be added.
     * @return \SkiaSharp\SKShader To be added.
     */
    public static function CreateLerp($weight, $dst, $src) {}

    /**
     * Creates a new shader that produces the same colors as invoking this shader and then applying the color filter.
     * @param \SkiaSharp\SKShader $shader The shader to apply.
     * @param \SkiaSharp\SKColorFilter $filter The color filter to apply.
     * @return \SkiaSharp\SKShader Returns a new , or an empty shader on error. This function never returns null.
     */
    public static function CreateColorFilter($shader, $filter) {}

    /**
     * Creates a shader that first applies the specified matrix and then applies the shader.
     * @param \SkiaSharp\SKShader $shader The shader to apply.
     * @param \SkiaSharp\SKMatrix $localMatrix The matrix to apply before applying the shader.
     * @return \SkiaSharp\SKShader Returns a new , or null on error.
     */
    public static function CreateLocalMatrix($shader, $localMatrix) {}

    /**
     * @return \System\IntPtr
     */
    public function get_Handle() {}

}
