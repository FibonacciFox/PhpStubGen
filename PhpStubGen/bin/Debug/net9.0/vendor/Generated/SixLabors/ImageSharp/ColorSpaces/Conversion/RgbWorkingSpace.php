<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\ColorSpaces\Conversion;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.ColorSpaces.Conversion.RgbWorkingSpace
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Base class for all implementations of .
 */
abstract class RgbWorkingSpace
{
    /**
     * @var \SixLabors\ImageSharp\ColorSpaces\CieXyz
     * Gets the reference white point
     */
    public $WhitePoint;

    /**
     * @var \SixLabors\ImageSharp\ColorSpaces\Conversion\RgbPrimariesChromaticityCoordinates
     * Gets the chromaticity of the rgb primaries.
     */
    public $ChromaticityCoordinates;

    /**
     * Expands a companded channel to its linear equivalent with respect to the energy.
     * @param float $channel The channel value.
     * @return float The  representing the linear channel value.
     */
    public function Expand($channel) {}

    /**
     * Compresses an uncompanded channel (linear) to its nonlinear equivalent (depends on the RGB color system).
     * @param float $channel The channel value.
     * @return float The  representing the nonlinear channel value.
     */
    public function Compress($channel) {}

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
