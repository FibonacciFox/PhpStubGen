<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Processing\Processors\Normalization;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Processing.Processors.Normalization.AdaptiveHistogramEqualizationProcessor
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Applies an adaptive histogram equalization to the image. The image is split up in tiles. For each tile a cumulative distribution function (cdf) is calculated. To calculate the final equalized pixel value, the cdf value of four adjacent tiles will be interpolated.
 */
class AdaptiveHistogramEqualizationProcessor extends \SixLabors\ImageSharp\Processing\Processors\Normalization\HistogramEqualizationProcessor
{
    /**
     * @var int
     * Gets the number of tiles the image is split into (horizontal and vertically) for the adaptive histogram equalization.
     */
    public $NumberOfTiles;

}
