<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Processing;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Processing.DitherExtensions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines dithering extensions to apply on an using Mutate/Clone.
 */
abstract class DitherExtensions
{
    /**
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext Dither(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, \SixLabors\ImageSharp\Processing\Processors\Dithering\IDither $dither)
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext Dither(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, \SixLabors\ImageSharp\Processing\Processors\Dithering\IDither $dither, float $ditherScale)
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext Dither(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, \SixLabors\ImageSharp\Rectangle $rectangle)
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext Dither(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, \SixLabors\ImageSharp\Processing\Processors\Dithering\IDither $dither, \SixLabors\ImageSharp\Rectangle $rectangle)
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext Dither(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, \SixLabors\ImageSharp\Processing\Processors\Dithering\IDither $dither, float $ditherScale, \SixLabors\ImageSharp\Rectangle $rectangle)
     */
    /**
     * Dithers the image reducing it to a web-safe palette using .
     * @param \SixLabors\ImageSharp\Processing\IImageProcessingContext $source The image this method extends.
     * @return \SixLabors\ImageSharp\Processing\IImageProcessingContext The  to allow chaining of operations.
     */
    public static function Dither($source) {}

}
