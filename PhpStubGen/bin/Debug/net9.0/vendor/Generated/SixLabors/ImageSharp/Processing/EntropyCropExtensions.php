<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Processing;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Processing.EntropyCropExtensions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines extensions that allow the application of entropy cropping operations on an using Mutate/Clone.
 */
abstract class EntropyCropExtensions
{
    /**
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext EntropyCrop(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, float $threshold)
     */
    /**
     * Crops an image to the area of greatest entropy using a threshold for entropic density of .5F.
     * @param \SixLabors\ImageSharp\Processing\IImageProcessingContext $source The image to crop.
     * @return \SixLabors\ImageSharp\Processing\IImageProcessingContext The  to allow chaining of operations.
     */
    public static function EntropyCrop($source) {}

}
