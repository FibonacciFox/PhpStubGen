<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Processing;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Processing.BokehBlurExtensions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Adds bokeh blurring extensions to the  type.
 */
abstract class BokehBlurExtensions
{
    /**
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext BokehBlur(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, int $radius, int $components, float $gamma)
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext BokehBlur(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, \SixLabors\ImageSharp\Rectangle $rectangle)
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext BokehBlur(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, int $radius, int $components, float $gamma, \SixLabors\ImageSharp\Rectangle $rectangle)
     */
    /**
     * Applies a bokeh blur to the image.
     * @param \SixLabors\ImageSharp\Processing\IImageProcessingContext $source The image this method extends.
     * @return \SixLabors\ImageSharp\Processing\IImageProcessingContext The  to allow chaining of operations.
     */
    public static function BokehBlur($source) {}

}
