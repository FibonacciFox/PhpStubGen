<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\ColorSpaces\Conversion;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.ColorSpaces.Conversion.GammaWorkingSpace
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The gamma working space.
 */
class GammaWorkingSpace extends \SixLabors\ImageSharp\ColorSpaces\Conversion\RgbWorkingSpace
{
    /**
     * @var float
     * Gets the gamma value.
     */
    public $Gamma;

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
