<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Processing;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Processing.DetectEdgesExtensions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines edge detection extensions applicable on an  using Mutate/Clone.
 */
abstract class DetectEdgesExtensions
{
    /**
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext DetectEdges(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, \SixLabors\ImageSharp\Rectangle $rectangle)
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext DetectEdges(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, \SixLabors\ImageSharp\Processing\Processors\Convolution\EdgeDetector2DKernel $kernel)
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext DetectEdges(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, \SixLabors\ImageSharp\Processing\Processors\Convolution\EdgeDetector2DKernel $kernel, bool $grayscale)
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext DetectEdges(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, \SixLabors\ImageSharp\Processing\Processors\Convolution\EdgeDetector2DKernel $kernel, \SixLabors\ImageSharp\Rectangle $rectangle)
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext DetectEdges(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, \SixLabors\ImageSharp\Processing\Processors\Convolution\EdgeDetector2DKernel $kernel, bool $grayscale, \SixLabors\ImageSharp\Rectangle $rectangle)
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext DetectEdges(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, \SixLabors\ImageSharp\Processing\Processors\Convolution\EdgeDetectorKernel $kernel)
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext DetectEdges(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, \SixLabors\ImageSharp\Processing\Processors\Convolution\EdgeDetectorKernel $kernel, bool $grayscale)
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext DetectEdges(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, \SixLabors\ImageSharp\Processing\Processors\Convolution\EdgeDetectorKernel $kernel, \SixLabors\ImageSharp\Rectangle $rectangle)
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext DetectEdges(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, \SixLabors\ImageSharp\Processing\Processors\Convolution\EdgeDetectorKernel $kernel, bool $grayscale, \SixLabors\ImageSharp\Rectangle $rectangle)
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext DetectEdges(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, \SixLabors\ImageSharp\Processing\Processors\Convolution\EdgeDetectorCompassKernel $kernel)
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext DetectEdges(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, \SixLabors\ImageSharp\Processing\Processors\Convolution\EdgeDetectorCompassKernel $kernel, bool $grayscale)
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext DetectEdges(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, \SixLabors\ImageSharp\Processing\Processors\Convolution\EdgeDetectorCompassKernel $kernel, \SixLabors\ImageSharp\Rectangle $rectangle)
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext DetectEdges(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, \SixLabors\ImageSharp\Processing\Processors\Convolution\EdgeDetectorCompassKernel $kernel, bool $grayscale, \SixLabors\ImageSharp\Rectangle $rectangle)
     */
    /**
     * Detects any edges within the image. Uses the  kernel operating in grayscale mode.
     * @param \SixLabors\ImageSharp\Processing\IImageProcessingContext $source The image this method extends.
     * @return \SixLabors\ImageSharp\Processing\IImageProcessingContext The  to allow chaining of operations.
     */
    public static function DetectEdges($source) {}

}
