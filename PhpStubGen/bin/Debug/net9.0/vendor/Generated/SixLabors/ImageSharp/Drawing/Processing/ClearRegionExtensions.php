<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Drawing\Processing;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Drawing.Processing.ClearRegionExtensions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Adds extensions that allow the filling of regions with various brushes to the  type.
 */
abstract class ClearRegionExtensions
{
    /**
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext Clear(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, \SixLabors\ImageSharp\Drawing\Processing\ShapeGraphicsOptions $options, \SixLabors\ImageSharp\Drawing\Processing\IBrush $brush, \SixLabors\ImageSharp\Drawing\Region $region)
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext Clear(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, \SixLabors\ImageSharp\Drawing\Processing\ShapeGraphicsOptions $options, \SixLabors\ImageSharp\Color $color, \SixLabors\ImageSharp\Drawing\Region $region)
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext Clear(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, \SixLabors\ImageSharp\Color $color, \SixLabors\ImageSharp\Drawing\Region $region)
     */
    /**
     * Flood fills the image with in the region with the specified brush without any blending.
     * @param \SixLabors\ImageSharp\Processing\IImageProcessingContext $source The image this method extends.
     * @param \SixLabors\ImageSharp\Drawing\Processing\IBrush $brush The brush.
     * @param \SixLabors\ImageSharp\Drawing\Region $region The region.
     * @return \SixLabors\ImageSharp\Processing\IImageProcessingContext The  to allow chaining of operations.
     */
    public static function Clear($source, $brush, $region) {}

}
