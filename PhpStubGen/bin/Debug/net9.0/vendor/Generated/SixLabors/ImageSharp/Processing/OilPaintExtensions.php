<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Processing;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Processing.OilPaintExtensions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines oil painting effect extensions applicable on an using Mutate/Clone.
 */
abstract class OilPaintExtensions
{
    /**
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext OilPaint(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, \SixLabors\ImageSharp\Rectangle $rectangle)
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext OilPaint(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, int $levels, int $brushSize)
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext OilPaint(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, int $levels, int $brushSize, \SixLabors\ImageSharp\Rectangle $rectangle)
     */
    /**
     * Alters the colors of the image recreating an oil painting effect with levels and brushSize set to 10 and 15 respectively.
     * @param \SixLabors\ImageSharp\Processing\IImageProcessingContext $source The image this method extends.
     * @return \SixLabors\ImageSharp\Processing\IImageProcessingContext The  to allow chaining of operations.
     */
    public static function OilPaint($source) {}

}
