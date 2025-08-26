<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Drawing\Processing;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Drawing.Processing.ClearRectangleExtensions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Adds extensions that allow the filling of rectangles to the  type.
 */
abstract class ClearRectangleExtensions
{
    /**
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext Clear(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, \SixLabors\ImageSharp\Drawing\Processing\ShapeGraphicsOptions $options, \SixLabors\ImageSharp\Drawing\Processing\IBrush $brush, \SixLabors\ImageSharp\RectangleF $shape)
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext Clear(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, \SixLabors\ImageSharp\Drawing\Processing\ShapeGraphicsOptions $options, \SixLabors\ImageSharp\Color $color, \SixLabors\ImageSharp\RectangleF $shape)
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext Clear(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, \SixLabors\ImageSharp\Color $color, \SixLabors\ImageSharp\RectangleF $shape)
     */
    /**
     * Flood fills the image in the shape of the provided rectangle with the specified brush without any blending.
     * @param \SixLabors\ImageSharp\Processing\IImageProcessingContext $source The image this method extends.
     * @param \SixLabors\ImageSharp\Drawing\Processing\IBrush $brush The brush.
     * @param \SixLabors\ImageSharp\RectangleF $shape The shape.
     * @return \SixLabors\ImageSharp\Processing\IImageProcessingContext The  to allow chaining of operations.
     */
    public static function Clear($source, $brush, $shape) {}

}
