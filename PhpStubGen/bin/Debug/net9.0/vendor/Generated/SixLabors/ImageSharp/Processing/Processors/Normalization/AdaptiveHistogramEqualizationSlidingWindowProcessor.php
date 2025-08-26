<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Processing\Processors\Normalization;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Processing.Processors.Normalization.AdaptiveHistogramEqualizationSlidingWindowProcessor
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Applies an adaptive histogram equalization to the image using an sliding window approach.
 */
class AdaptiveHistogramEqualizationSlidingWindowProcessor extends \SixLabors\ImageSharp\Processing\Processors\Normalization\HistogramEqualizationProcessor
{
    /**
     * @var int
     * Gets the number of tiles the image is split into (horizontal and vertically) for the adaptive histogram equalization.
     */
    public $NumberOfTiles;

}
