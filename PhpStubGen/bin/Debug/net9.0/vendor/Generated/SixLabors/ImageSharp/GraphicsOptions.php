<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.GraphicsOptions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Options for influencing the drawing functions.
 */
class GraphicsOptions
{
    /**
     * @var bool
     * Gets or sets a value indicating whether antialiasing should be applied. Defaults to true.
     */
    public $Antialias;

    /**
     * @var int
     * Gets or sets a value indicating the number of subpixels to use while rendering with antialiasing enabled. Defaults to 16.
     */
    public $AntialiasSubpixelDepth;

    /**
     * @var float
     * Gets or sets a value between indicating the blending percentage to apply to the drawing operation. Range 0..1; Defaults to 1.
     */
    public $BlendPercentage;

    /**
     * @var \SixLabors\ImageSharp\PixelFormats\PixelColorBlendingMode
     * Gets or sets a value indicating the color blending mode to apply to the drawing operation. Defaults to .
     */
    public $ColorBlendingMode;

    /**
     * @var \SixLabors\ImageSharp\PixelFormats\PixelAlphaCompositionMode
     * Gets or sets a value indicating the alpha composition mode to apply to the drawing operation Defaults to .
     */
    public $AlphaCompositionMode;

    /**
     * @return \SixLabors\ImageSharp\GraphicsOptions
     */
    public function DeepClone() {}

}
