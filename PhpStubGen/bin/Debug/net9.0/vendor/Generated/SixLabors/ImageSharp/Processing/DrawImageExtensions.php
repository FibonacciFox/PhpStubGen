<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Processing;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Processing.DrawImageExtensions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Adds extensions that allow the drawing of images to the  type.
 */
abstract class DrawImageExtensions
{
    /**
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext DrawImage(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, \SixLabors\ImageSharp\Image $image, \SixLabors\ImageSharp\PixelFormats\PixelColorBlendingMode $colorBlending, float $opacity)
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext DrawImage(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, \SixLabors\ImageSharp\Image $image, \SixLabors\ImageSharp\PixelFormats\PixelColorBlendingMode $colorBlending, \SixLabors\ImageSharp\PixelFormats\PixelAlphaCompositionMode $alphaComposition, float $opacity)
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext DrawImage(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, \SixLabors\ImageSharp\Image $image, \SixLabors\ImageSharp\GraphicsOptions $options)
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext DrawImage(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, \SixLabors\ImageSharp\Image $image, \SixLabors\ImageSharp\Point $location, float $opacity)
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext DrawImage(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, \SixLabors\ImageSharp\Image $image, \SixLabors\ImageSharp\Point $location, \SixLabors\ImageSharp\PixelFormats\PixelColorBlendingMode $colorBlending, float $opacity)
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext DrawImage(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, \SixLabors\ImageSharp\Image $image, \SixLabors\ImageSharp\Point $location, \SixLabors\ImageSharp\PixelFormats\PixelColorBlendingMode $colorBlending, \SixLabors\ImageSharp\PixelFormats\PixelAlphaCompositionMode $alphaComposition, float $opacity)
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext DrawImage(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, \SixLabors\ImageSharp\Image $image, \SixLabors\ImageSharp\Point $location, \SixLabors\ImageSharp\GraphicsOptions $options)
     */
    /**
     * Draws the given image together with the current one by blending their pixels.
     * @param \SixLabors\ImageSharp\Processing\IImageProcessingContext $source The image this method extends.
     * @param \SixLabors\ImageSharp\Image $image The image to blend with the currently processing image.
     * @param float $opacity The opacity of the image to blend. Must be between 0 and 1.
     * @return \SixLabors\ImageSharp\Processing\IImageProcessingContext The .
     */
    public static function DrawImage($source, $image, $opacity) {}

}
