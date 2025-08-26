<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Processing\Processors\Convolution;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Processing.Processors.Convolution.EdgeDetectorCompassProcessor
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines edge detection using eight gradient operators.
 */
class EdgeDetectorCompassProcessor implements \SixLabors\ImageSharp\Processing\Processors\IImageProcessor
{
    /**
     * @var \SixLabors\ImageSharp\Processing\Processors\Convolution\EdgeDetectorCompassKernel
     * Gets the edge detector kernel.
     */
    public $Kernel;

    /**
     * @var bool
     * Gets a value indicating whether to convert the image to grayscale before performing edge detection.
     */
    public $Grayscale;

}
