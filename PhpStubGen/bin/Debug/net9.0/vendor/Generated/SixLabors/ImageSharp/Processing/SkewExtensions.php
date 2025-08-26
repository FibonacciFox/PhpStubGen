<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Processing;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Processing.SkewExtensions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines extensions that allow the application of skew operations on an using Mutate/Clone.
 */
abstract class SkewExtensions
{
    /**
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext Skew(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, float $degreesX, float $degreesY, \SixLabors\ImageSharp\Processing\Processors\Transforms\IResampler $sampler)
     */
    /**
     * Skews an image by the given angles in degrees.
     * @param \SixLabors\ImageSharp\Processing\IImageProcessingContext $source The image to skew.
     * @param float $degreesX The angle in degrees to perform the skew along the x-axis.
     * @param float $degreesY The angle in degrees to perform the skew along the y-axis.
     * @return \SixLabors\ImageSharp\Processing\IImageProcessingContext The  to allow chaining of operations.
     */
    public static function Skew($source, $degreesX, $degreesY) {}

}
