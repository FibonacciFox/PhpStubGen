<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Processing\Processors\Quantization;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Processing.Processors.Quantization.QuantizerOptions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines options for quantization.
 */
class QuantizerOptions
{
    /**
     * @var \SixLabors\ImageSharp\Processing\Processors\Dithering\IDither
     * Gets or sets the  algorithm to apply to the output image. Defaults to ; set to  for no dithering.
     */
    public $Dither;

    /**
     * @var float
     * Gets or sets the dithering scale used to adjust the amount of dither. Range 0..1. Defaults to .
     */
    public $DitherScale;

    /**
     * @var int
     * Gets or sets the maximum number of colors to hold in the color palette. Range 0..256. Defaults to .
     */
    public $MaxColors;

}
