<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Drawing\Processing;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Drawing.Processing.FillPathExtensions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Adds extensions that allow the filling of polygon outlines to the  type.
 */
abstract class FillPathExtensions
{
    /**
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext Fill(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, \SixLabors\ImageSharp\Drawing\Processing\ShapeGraphicsOptions $options, \SixLabors\ImageSharp\Drawing\Processing\IBrush $brush, \SixLabors\ImageSharp\Drawing\IPath $path)
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext Fill(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, \SixLabors\ImageSharp\Drawing\Processing\ShapeGraphicsOptions $options, \SixLabors\ImageSharp\Color $color, \SixLabors\ImageSharp\Drawing\IPath $path)
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext Fill(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, \SixLabors\ImageSharp\Color $color, \SixLabors\ImageSharp\Drawing\IPath $path)
     */
    /**
     * Flood fills the image in the shape of the provided polygon with the specified brush.
     * @param \SixLabors\ImageSharp\Processing\IImageProcessingContext $source The image this method extends.
     * @param \SixLabors\ImageSharp\Drawing\Processing\IBrush $brush The brush.
     * @param \SixLabors\ImageSharp\Drawing\IPath $path The path.
     * @return \SixLabors\ImageSharp\Processing\IImageProcessingContext The  to allow chaining of operations.
     */
    public static function Fill($source, $brush, $path) {}

}
