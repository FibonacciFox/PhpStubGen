<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Processing\Processors\Overlays;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Processing.Processors.Overlays.VignetteProcessor
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines a radial vignette effect applicable to an .
 */
class VignetteProcessor implements \SixLabors\ImageSharp\Processing\Processors\IImageProcessor
{
    /**
     * @var \SixLabors\ImageSharp\GraphicsOptions
     * Gets the options effecting blending and composition
     */
    public $GraphicsOptions;

    /**
     * @var \SixLabors\ImageSharp\Color
     * Gets the vignette color to apply.
     */
    public $VignetteColor;

}
