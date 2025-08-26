<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Processing\Processors\Quantization;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Processing.Processors.Quantization.DefaultPixelSamplingStrategy
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A pixel sampling strategy that enumerates a limited amount of rows from different frames, if the total number of pixels is over a threshold.
 */
class DefaultPixelSamplingStrategy implements \SixLabors\ImageSharp\Processing\Processors\Quantization\IPixelSamplingStrategy
{
    /**
     * @var int
     * Gets the maximum number of pixels to process. (The threshold.)
     */
    public $MaximumPixels;

    /**
     * @var float
     * Gets a value indicating: always scan at least this portion of total pixels within the image. The default is 0.1 (10%).
     */
    public $MinimumScanRatio;

}
