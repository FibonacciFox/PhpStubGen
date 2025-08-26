<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\ColorSpaces\Conversion;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.ColorSpaces.Conversion.ColorSpaceConverter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides methods to allow the conversion of color values between different color spaces.
 */
class ColorSpaceConverter
{
    /**
     * Converts a  into a
     * @param \SixLabors\ImageSharp\ColorSpaces\Hsl $color The color to convert.
     * @return \SixLabors\ImageSharp\ColorSpaces\CieXyy The
     */
    public function ToCieXyy($color) {}

    /**
     * Converts a  into a .
     * @param \SixLabors\ImageSharp\ColorSpaces\Lms $color The color to convert.
     * @return \SixLabors\ImageSharp\ColorSpaces\Hsl The
     */
    public function ToHsl($color) {}

    /**
     * Converts a  into a
     * @param \SixLabors\ImageSharp\ColorSpaces\Lms $color The color to convert.
     * @return \SixLabors\ImageSharp\ColorSpaces\Hsv The
     */
    public function ToHsv($color) {}

}
