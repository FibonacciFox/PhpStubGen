<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Processing\Processors\Binarization;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Processing.Processors.Binarization.AdaptiveThresholdProcessor
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Performs Bradley Adaptive Threshold filter against an image.
 */
class AdaptiveThresholdProcessor implements \SixLabors\ImageSharp\Processing\Processors\IImageProcessor
{
    /**
     * @var \SixLabors\ImageSharp\Color
     * Gets or sets upper color limit for thresholding.
     */
    public $Upper;

    /**
     * @var \SixLabors\ImageSharp\Color
     * Gets or sets lower color limit for threshold.
     */
    public $Lower;

    /**
     * @var float
     * Gets or sets the value for threshold limit.
     */
    public $ThresholdLimit;

}
