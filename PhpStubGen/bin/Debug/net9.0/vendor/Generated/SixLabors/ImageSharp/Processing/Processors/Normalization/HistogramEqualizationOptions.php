<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Processing\Processors\Normalization;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Processing.Processors.Normalization.HistogramEqualizationOptions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Data container providing the different options for the histogram equalization.
 */
class HistogramEqualizationOptions
{
    /**
     * @var \SixLabors\ImageSharp\Processing\Processors\Normalization\HistogramEqualizationOptions
     * Gets the default  instance.
     */
    public static $Default;

    /**
     * @var \SixLabors\ImageSharp\Processing\Processors\Normalization\HistogramEqualizationMethod
     * Gets or sets the histogram equalization method to use. Defaults to global histogram equalization.
     */
    public $Method;

    /**
     * @var int
     * Gets or sets the number of different luminance levels. Typical values are 256 for 8-bit grayscale images or 65536 for 16-bit grayscale images. Defaults to 256.
     */
    public $LuminanceLevels;

    /**
     * @var bool
     * Gets or sets a value indicating whether to clip the histogram bins at a specific value. It is recommended to use clipping when the AdaptiveTileInterpolation method is used, to suppress artifacts which can occur on the borders of the tiles. Defaults to false.
     */
    public $ClipHistogram;

    /**
     * @var int
     * Gets or sets the histogram clip limit. Adaptive histogram equalization may cause noise to be amplified in near constant regions. To reduce this problem, histogram bins which exceed a given limit will be capped at this value. The exceeding values will be redistributed equally to all other bins. The clipLimit depends on the size of the tiles the image is split into and therefore the image size itself. Defaults to 350.
     */
    public $ClipLimit;

    /**
     * @var int
     * Gets or sets the number of tiles the image is split into (horizontal and vertically) for the adaptive histogram equalization. Defaults to 8.
     */
    public $NumberOfTiles;

}
