<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Drawing\Processing;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Drawing.Processing.FillExtensions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Adds extensions that allow the filling of regions with various brushes to the  type.
 */
abstract class FillExtensions
{
    /**
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext Fill(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, \SixLabors\ImageSharp\GraphicsOptions $options, \SixLabors\ImageSharp\Drawing\Processing\IBrush $brush)
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext Fill(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, \SixLabors\ImageSharp\GraphicsOptions $options, \SixLabors\ImageSharp\Color $color)
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext Fill(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, \SixLabors\ImageSharp\Color $color)
     */
    /**
     * Flood fills the image with the specified brush.
     * @param \SixLabors\ImageSharp\Processing\IImageProcessingContext $source The image this method extends.
     * @param \SixLabors\ImageSharp\Drawing\Processing\IBrush $brush The details how to fill the region of interest.
     * @return \SixLabors\ImageSharp\Processing\IImageProcessingContext The  to allow chaining of operations.
     */
    public static function Fill($source, $brush) {}

}
