<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Processing;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Processing.CropExtensions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines extensions that allow the application of cropping operations on an using Mutate/Clone.
 */
abstract class CropExtensions
{
    /**
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext Crop(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, int $width, int $height)
     */
    /**
     * Crops an image to the given rectangle.
     * @param \SixLabors\ImageSharp\Processing\IImageProcessingContext $source The image to crop.
     * @param \SixLabors\ImageSharp\Rectangle $cropRectangle The  structure that specifies the portion of the image object to retain.
     * @return \SixLabors\ImageSharp\Processing\IImageProcessingContext The  to allow chaining of operations.
     */
    public static function Crop($source, $cropRectangle) {}

}
