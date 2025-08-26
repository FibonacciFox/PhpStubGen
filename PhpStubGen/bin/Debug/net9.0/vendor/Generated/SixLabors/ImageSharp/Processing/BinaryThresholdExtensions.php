<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Processing;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Processing.BinaryThresholdExtensions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines extension methods to apply binary thresholding on an using Mutate/Clone.
 */
abstract class BinaryThresholdExtensions
{
    /**
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext BinaryThreshold(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, float $threshold, \SixLabors\ImageSharp\Rectangle $rectangle)
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext BinaryThreshold(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, float $threshold, \SixLabors\ImageSharp\Color $upperColor, \SixLabors\ImageSharp\Color $lowerColor)
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext BinaryThreshold(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, float $threshold, \SixLabors\ImageSharp\Color $upperColor, \SixLabors\ImageSharp\Color $lowerColor, \SixLabors\ImageSharp\Rectangle $rectangle)
     */
    /**
     * Applies binarization to the image splitting the pixels at the given threshold.
     * @param \SixLabors\ImageSharp\Processing\IImageProcessingContext $source The image this method extends.
     * @param float $threshold The threshold to apply binarization of the image. Must be between 0 and 1.
     * @return \SixLabors\ImageSharp\Processing\IImageProcessingContext The  to allow chaining of operations.
     */
    public static function BinaryThreshold($source, $threshold) {}

}
