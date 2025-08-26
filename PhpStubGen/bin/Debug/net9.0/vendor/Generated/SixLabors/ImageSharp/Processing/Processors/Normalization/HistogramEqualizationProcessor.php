<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Processing\Processors\Normalization;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Processing.Processors.Normalization.HistogramEqualizationProcessor
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines a processor that normalizes the histogram of an image.
 */
abstract class HistogramEqualizationProcessor implements \SixLabors\ImageSharp\Processing\Processors\IImageProcessor
{
    /**
     * @var int
     * Gets the number of luminance levels.
     */
    public $LuminanceLevels;

    /**
     * @var bool
     * Gets a value indicating whether to clip the histogram bins at a specific value.
     */
    public $ClipHistogram;

    /**
     * @var int
     * Gets the histogram clip limit. Histogram bins which exceed this limit, will be capped at this value.
     */
    public $ClipLimit;

    /**
     * Creates the  that implements the algorithm defined by the given .
     * @param \SixLabors\ImageSharp\Processing\Processors\Normalization\HistogramEqualizationOptions $options The .
     * @return \SixLabors\ImageSharp\Processing\Processors\Normalization\HistogramEqualizationProcessor The .
     */
    public static function FromOptions($options) {}

}
