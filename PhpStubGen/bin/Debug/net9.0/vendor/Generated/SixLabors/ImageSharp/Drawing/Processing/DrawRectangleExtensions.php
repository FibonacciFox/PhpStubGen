<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Drawing\Processing;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Drawing.Processing.DrawRectangleExtensions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Adds extensions that allow the drawing of rectangles to the  type.
 */
abstract class DrawRectangleExtensions
{
    /**
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext Draw(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, \SixLabors\ImageSharp\Drawing\Processing\ShapeGraphicsOptions $options, \SixLabors\ImageSharp\Drawing\Processing\IPen $pen, \SixLabors\ImageSharp\RectangleF $shape)
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext Draw(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, \SixLabors\ImageSharp\Drawing\Processing\ShapeGraphicsOptions $options, \SixLabors\ImageSharp\Drawing\Processing\IBrush $brush, float $thickness, \SixLabors\ImageSharp\RectangleF $shape)
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext Draw(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, \SixLabors\ImageSharp\Drawing\Processing\IBrush $brush, float $thickness, \SixLabors\ImageSharp\RectangleF $shape)
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext Draw(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, \SixLabors\ImageSharp\Drawing\Processing\ShapeGraphicsOptions $options, \SixLabors\ImageSharp\Color $color, float $thickness, \SixLabors\ImageSharp\RectangleF $shape)
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext Draw(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, \SixLabors\ImageSharp\Color $color, float $thickness, \SixLabors\ImageSharp\RectangleF $shape)
     */
    /**
     * Draws the outline of the rectangle with the provided pen.
     * @param \SixLabors\ImageSharp\Processing\IImageProcessingContext $source The image this method extends.
     * @param \SixLabors\ImageSharp\Drawing\Processing\IPen $pen The pen.
     * @param \SixLabors\ImageSharp\RectangleF $shape The shape.
     * @return \SixLabors\ImageSharp\Processing\IImageProcessingContext The  to allow chaining of operations.
     */
    public static function Draw($source, $pen, $shape) {}

}
