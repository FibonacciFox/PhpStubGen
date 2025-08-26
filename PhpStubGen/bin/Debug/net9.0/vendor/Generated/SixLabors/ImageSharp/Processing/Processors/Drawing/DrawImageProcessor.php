<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Processing\Processors\Drawing;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Processing.Processors.Drawing.DrawImageProcessor
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Combines two images together by blending the pixels.
 */
class DrawImageProcessor implements \SixLabors\ImageSharp\Processing\Processors\IImageProcessor
{
    /**
     * @var \SixLabors\ImageSharp\Image
     * Gets the image to blend.
     */
    public $Image;

    /**
     * @var \SixLabors\ImageSharp\Point
     * Gets the location to draw the blended image.
     */
    public $Location;

    /**
     * @var \SixLabors\ImageSharp\PixelFormats\PixelColorBlendingMode
     * Gets the blending mode to use when drawing the image.
     */
    public $ColorBlendingMode;

    /**
     * @var \SixLabors\ImageSharp\PixelFormats\PixelAlphaCompositionMode
     * Gets the Alpha blending mode to use when drawing the image.
     */
    public $AlphaCompositionMode;

    /**
     * @var float
     * Gets the opacity of the image to blend.
     */
    public $Opacity;

}
