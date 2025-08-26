<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Processing\Processors\Convolution;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Processing.Processors.Convolution.BokehBlurProcessor
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Applies bokeh blur processing to the image.
 */
class BokehBlurProcessor implements \SixLabors\ImageSharp\Processing\Processors\IImageProcessor
{
    /**
     * @var int
     * Gets the radius.
     */
    public $Radius;

    /**
     * @var int
     * Gets the number of components.
     */
    public $Components;

    /**
     * @var float
     * Gets the gamma highlight factor to use when applying the effect.
     */
    public $Gamma;

}
