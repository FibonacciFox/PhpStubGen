<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Processing\Processors\Convolution;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Processing.Processors.Convolution.EdgeDetectorProcessor
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines edge detection using a single 2D gradient operator.
 */
class EdgeDetectorProcessor implements \SixLabors\ImageSharp\Processing\Processors\IImageProcessor
{
    /**
     * @var \SixLabors\ImageSharp\Processing\Processors\Convolution\EdgeDetectorKernel
     * Gets the edge detector kernel.
     */
    public $Kernel;

    /**
     * @var bool
     * Gets a value indicating whether to convert the image to grayscale before performing edge detection.
     */
    public $Grayscale;

}
