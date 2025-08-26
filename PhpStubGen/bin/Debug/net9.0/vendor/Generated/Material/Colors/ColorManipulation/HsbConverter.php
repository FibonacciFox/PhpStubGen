<?php
declare(strict_types=1);

namespace Material\Colors\ColorManipulation;

/**
 * Stub generated from .NET type Material.Colors.ColorManipulation.HsbConverter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class HsbConverter
{
    /**
     * @param \Material\Colors\ColorManipulation\Hsb $hsv
     * @return \Avalonia\Media\Color
     */
    public static function ToColor($hsv) {}

    /**
     * @param \Avalonia\Media\Color $color
     * @return \Material\Colors\ColorManipulation\Hsb
     */
    public static function ToHsb($color) {}

}
