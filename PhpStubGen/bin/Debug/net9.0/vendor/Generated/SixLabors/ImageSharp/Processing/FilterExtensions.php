<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Processing;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Processing.FilterExtensions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines extensions that allow the application of composable filters to an using Mutate/Clone.
 */
abstract class FilterExtensions
{
    /**
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext Filter(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, \SixLabors\ImageSharp\ColorMatrix $matrix, \SixLabors\ImageSharp\Rectangle $rectangle)
     */
    /**
     * Filters an image by the given color matrix
     * @param \SixLabors\ImageSharp\Processing\IImageProcessingContext $source The image this method extends.
     * @param \SixLabors\ImageSharp\ColorMatrix $matrix The filter color matrix
     * @return \SixLabors\ImageSharp\Processing\IImageProcessingContext The  to allow chaining of operations.
     */
    public static function Filter($source, $matrix) {}

}
