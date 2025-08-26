<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Processing\Processors\Convolution;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Processing.Processors.Convolution.GaussianSharpenProcessor
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines Gaussian sharpening by a (Sigma, Radius) pair.
 */
class GaussianSharpenProcessor implements \SixLabors\ImageSharp\Processing\Processors\IImageProcessor
{
    /**
     * @var float
     * Gets the sigma value representing the weight of the blur
     */
    public $Sigma;

    /**
     * @var int
     * Gets the radius defining the size of the area to sample.
     */
    public $Radius;

}
