<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Processing\Processors\Binarization;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Processing.Processors.Binarization.BinaryThresholdProcessor
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Performs simple binary threshold filtering against an image.
 */
class BinaryThresholdProcessor implements \SixLabors\ImageSharp\Processing\Processors\IImageProcessor
{
    /**
     * @var float
     * Gets the threshold value.
     */
    public $Threshold;

    /**
     * @var \SixLabors\ImageSharp\Color
     * Gets the color to use for pixels that are above the threshold.
     */
    public $UpperColor;

    /**
     * @var \SixLabors\ImageSharp\Color
     * Gets the color to use for pixels that fall below the threshold.
     */
    public $LowerColor;

}
