<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Processing;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Processing.VignetteExtensions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines extensions that allow the application of a radial glow to an using Mutate/Clone.
 */
abstract class VignetteExtensions
{
    /**
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext Vignette(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, \SixLabors\ImageSharp\Color $color)
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext Vignette(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, float $radiusX, float $radiusY)
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext Vignette(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, \SixLabors\ImageSharp\Rectangle $rectangle)
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext Vignette(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, \SixLabors\ImageSharp\Color $color, float $radiusX, float $radiusY, \SixLabors\ImageSharp\Rectangle $rectangle)
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext Vignette(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, \SixLabors\ImageSharp\GraphicsOptions $options)
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext Vignette(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, \SixLabors\ImageSharp\GraphicsOptions $options, \SixLabors\ImageSharp\Color $color)
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext Vignette(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, \SixLabors\ImageSharp\GraphicsOptions $options, float $radiusX, float $radiusY)
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext Vignette(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, \SixLabors\ImageSharp\GraphicsOptions $options, \SixLabors\ImageSharp\Rectangle $rectangle)
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext Vignette(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, \SixLabors\ImageSharp\GraphicsOptions $options, \SixLabors\ImageSharp\Color $color, float $radiusX, float $radiusY, \SixLabors\ImageSharp\Rectangle $rectangle)
     */
    /**
     * Applies a radial vignette effect to an image.
     * @param \SixLabors\ImageSharp\Processing\IImageProcessingContext $source The image this method extends.
     * @return \SixLabors\ImageSharp\Processing\IImageProcessingContext The  to allow chaining of operations.
     */
    public static function Vignette($source) {}

}
