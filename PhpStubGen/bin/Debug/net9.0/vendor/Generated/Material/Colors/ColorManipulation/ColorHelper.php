<?php
declare(strict_types=1);

namespace Material\Colors\ColorManipulation;

/**
 * Stub generated from .NET type Material.Colors.ColorManipulation.ColorHelper
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class ColorHelper
{
    /**
     * @method \Avalonia\Media\Color PickContrastColor(\Avalonia\Media\Color $color, \Avalonia\Media\Color $a, \Avalonia\Media\Color $b, float $ratio)
     */
    /**
     * @param \Avalonia\Media\Color $color
     * @return \Avalonia\Media\Color
     */
    public static function ContrastingForegroundColor($color) {}

    /**
     * @param \Avalonia\Media\Color $color
     * @param float $ratio
     * @return \Avalonia\Media\Color
     */
    public static function PickContrastColor($color, $ratio = null) {}

    /**
     * @param \Avalonia\Media\Color $color
     * @param int $amount
     * @return \Avalonia\Media\Color
     */
    public static function ShiftLightness($color, $amount = null) {}

    /**
     * @param \Avalonia\Media\Color $color
     * @param int $amount
     * @return \Avalonia\Media\Color
     */
    public static function Darken($color, $amount = null) {}

    /**
     * @param \Avalonia\Media\Color $color
     * @param int $amount
     * @return \Avalonia\Media\Color
     */
    public static function Lighten($color, $amount = null) {}

    /**
     * @param \Avalonia\Media\Color $c
     * @return float
     */
    public static function RelativeLuminance($c) {}

    /**
     * @param \Avalonia\Media\Color $a
     * @param \Avalonia\Media\Color $b
     * @return float
     */
    public static function Contrast($a, $b) {}

    /**
     * @param \Avalonia\Media\Color $color
     * @param \Avalonia\Media\Color $other
     * @return float
     */
    public static function Difference($color, $other) {}

}
