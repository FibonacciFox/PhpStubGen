<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\ColorSpaces\Conversion;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.ColorSpaces.Conversion.RgbPrimariesChromaticityCoordinates
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents the chromaticity coordinates of RGB primaries. One of the specifiers of .
 */
class RgbPrimariesChromaticityCoordinates extends \System\ValueType
{
    /**
     * @var \SixLabors\ImageSharp\ColorSpaces\Conversion\CieXyChromaticityCoordinates
     * Gets the chromaticity coordinates of the red channel.
     */
    public $R;

    /**
     * @var \SixLabors\ImageSharp\ColorSpaces\Conversion\CieXyChromaticityCoordinates
     * Gets the chromaticity coordinates of the green channel.
     */
    public $G;

    /**
     * @var \SixLabors\ImageSharp\ColorSpaces\Conversion\CieXyChromaticityCoordinates
     * Gets the chromaticity coordinates of the blue channel.
     */
    public $B;

    /**
     * @method bool Equals(\SixLabors\ImageSharp\ColorSpaces\Conversion\RgbPrimariesChromaticityCoordinates $other)
     */
    /**
     * @param \System\Object $obj
     * @return bool
     */
    public function Equals($obj) {}

    /**
     * @return int
     */
    public function GetHashCode() {}

}
