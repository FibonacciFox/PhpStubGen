<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Processing\Processors\Convolution;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Processing.Processors.Convolution.EdgeDetector2DProcessor
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines edge detection using the two 1D gradient operators.
 */
class EdgeDetector2DProcessor implements \SixLabors\ImageSharp\Processing\Processors\IImageProcessor
{
    /**
     * @var \SixLabors\ImageSharp\Processing\Processors\Convolution\EdgeDetector2DKernel
     * Gets the 2D edge detector kernel.
     */
    public $Kernel;

    /**
     * @var bool
     * Gets a value indicating whether to convert the image to grayscale before performing edge detection.
     */
    public $Grayscale;

}
