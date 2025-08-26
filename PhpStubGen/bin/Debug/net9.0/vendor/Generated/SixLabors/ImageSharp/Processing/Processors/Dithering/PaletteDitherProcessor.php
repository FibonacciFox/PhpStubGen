<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Processing\Processors\Dithering;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Processing.Processors.Dithering.PaletteDitherProcessor
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Allows the consumption a palette to dither an image.
 */
class PaletteDitherProcessor implements \SixLabors\ImageSharp\Processing\Processors\IImageProcessor
{
    /**
     * @var \SixLabors\ImageSharp\Processing\Processors\Dithering\IDither
     * Gets the dithering algorithm to apply to the output image.
     */
    public $Dither;

    /**
     * @var float
     * Gets the dithering scale used to adjust the amount of dither. Range 0..1.
     */
    public $DitherScale;

}
