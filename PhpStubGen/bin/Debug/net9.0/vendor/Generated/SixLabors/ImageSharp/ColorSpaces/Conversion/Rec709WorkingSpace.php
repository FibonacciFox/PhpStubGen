<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\ColorSpaces\Conversion;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.ColorSpaces.Conversion.Rec709WorkingSpace
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Rec. 709 (ITU-R Recommendation BT.709) working space.
 */
class Rec709WorkingSpace extends \SixLabors\ImageSharp\ColorSpaces\Conversion\RgbWorkingSpace
{
    /**
     * @param float $channel
     * @return float
     */
    public function Compress($channel) {}

    /**
     * @param float $channel
     * @return float
     */
    public function Expand($channel) {}

}
