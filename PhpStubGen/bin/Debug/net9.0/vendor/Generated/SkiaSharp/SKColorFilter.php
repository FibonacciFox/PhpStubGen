<?php
declare(strict_types=1);

namespace SkiaSharp;

/**
 * Stub generated from .NET type SkiaSharp.SKColorFilter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Color filters for use with the  property of a .
 */
class SKColorFilter extends \SkiaSharp\SKObject implements \SkiaSharp\ISKReferenceCounted
{
    /**
     * @method \SkiaSharp\SKColorFilter CreateTable(array $tableA, array $tableR, array $tableG, array $tableB)
     * @method \SkiaSharp\SKColorFilter CreateHighContrast(bool $grayscale, \SkiaSharp\SKHighContrastConfigInvertStyle $invertStyle, float $contrast)
     */
    /**
     * Creates a new color filter that uses the specified color and mode.
     * @param \SkiaSharp\SKColor $c The source color used with the specified mode.
     * @param \SkiaSharp\SKBlendMode $mode The blend mode mode that is applied to each color.
     * @return \SkiaSharp\SKColorFilter Returns the new , or  if the mode will have no effect.
     */
    public static function CreateBlendMode($c, $mode) {}

    /**
     * Creates a new lighting color filter that multiplies the RGB channels by one color, and then adds a second color, pinning the result for each component to [0..255].
     * @param \SkiaSharp\SKColor $mul The color to multiply the source color by. The alpha component is ignored.
     * @param \SkiaSharp\SKColor $add The color to add to the source color. The alpha component is ignored.
     * @return \SkiaSharp\SKColorFilter Returns the new .
     */
    public static function CreateLighting($mul, $add) {}

    /**
     * Creates a new composition color filter, whose effect is to first apply the inner filter and then apply the outer filter to the result of the inner.
     * @param \SkiaSharp\SKColorFilter $outer The outer (second) filter to apply.
     * @param \SkiaSharp\SKColorFilter $inner The inner (first) filter to apply.
     * @return \SkiaSharp\SKColorFilter Returns the new .
     */
    public static function CreateCompose($outer, $inner) {}

    /**
     * Creates a new color filter that transforms a color by a 4x5 (row-major) matrix.
     * @param array $matrix An array of  elements.
     * @return \SkiaSharp\SKColorFilter Returns the new .
     */
    public static function CreateColorMatrix($matrix) {}

    /**
     * Creates a new luminance-to-alpha color filter.
     * @return \SkiaSharp\SKColorFilter Returns the new .
     */
    public static function CreateLumaColor() {}

    /**
     * Creates a new table color filter.
     * @param array $table The table of values for each color component, with a length of .
     * @return \SkiaSharp\SKColorFilter Returns the new .
     */
    public static function CreateTable($table) {}

    /**
     * Creates a new high contrast color filter which provides transformations to improve contrast for users with low vision.
     * @param \SkiaSharp\SKHighContrastConfig $config The high contrast configuration settings.
     * @return \SkiaSharp\SKColorFilter Returns the new .
     */
    public static function CreateHighContrast($config) {}

    /**
     * @return \System\IntPtr
     */
    public function get_Handle() {}

}
