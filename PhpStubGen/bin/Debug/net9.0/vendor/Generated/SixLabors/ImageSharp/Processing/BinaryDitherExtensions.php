<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Processing;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Processing.BinaryDitherExtensions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines extensions to apply binary dithering on an using Mutate/Clone.
 */
abstract class BinaryDitherExtensions
{
    /**
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext BinaryDither(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, \SixLabors\ImageSharp\Processing\Processors\Dithering\IDither $dither, \SixLabors\ImageSharp\Color $upperColor, \SixLabors\ImageSharp\Color $lowerColor)
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext BinaryDither(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, \SixLabors\ImageSharp\Processing\Processors\Dithering\IDither $dither, \SixLabors\ImageSharp\Rectangle $rectangle)
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext BinaryDither(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, \SixLabors\ImageSharp\Processing\Processors\Dithering\IDither $dither, \SixLabors\ImageSharp\Color $upperColor, \SixLabors\ImageSharp\Color $lowerColor, \SixLabors\ImageSharp\Rectangle $rectangle)
     */
    /**
     * Dithers the image reducing it to two colors using ordered dithering.
     * @param \SixLabors\ImageSharp\Processing\IImageProcessingContext $source The image this method extends.
     * @param \SixLabors\ImageSharp\Processing\Processors\Dithering\IDither $dither The ordered ditherer.
     * @return \SixLabors\ImageSharp\Processing\IImageProcessingContext The  to allow chaining of operations.
     */
    public static function BinaryDither($source, $dither) {}

}
