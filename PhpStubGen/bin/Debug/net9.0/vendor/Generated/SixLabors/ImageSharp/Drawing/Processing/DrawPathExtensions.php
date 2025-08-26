<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Drawing\Processing;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Drawing.Processing.DrawPathExtensions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Adds extensions that allow the drawing of polygon outlines to the  type.
 */
abstract class DrawPathExtensions
{
    /**
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext Draw(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, \SixLabors\ImageSharp\Drawing\Processing\ShapeGraphicsOptions $options, \SixLabors\ImageSharp\Drawing\Processing\IPen $pen, \SixLabors\ImageSharp\Drawing\IPath $path)
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext Draw(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, \SixLabors\ImageSharp\Drawing\Processing\ShapeGraphicsOptions $options, \SixLabors\ImageSharp\Drawing\Processing\IBrush $brush, float $thickness, \SixLabors\ImageSharp\Drawing\IPath $path)
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext Draw(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, \SixLabors\ImageSharp\Drawing\Processing\IBrush $brush, float $thickness, \SixLabors\ImageSharp\Drawing\IPath $path)
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext Draw(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, \SixLabors\ImageSharp\Drawing\Processing\ShapeGraphicsOptions $options, \SixLabors\ImageSharp\Color $color, float $thickness, \SixLabors\ImageSharp\Drawing\IPath $path)
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext Draw(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, \SixLabors\ImageSharp\Color $color, float $thickness, \SixLabors\ImageSharp\Drawing\IPath $path)
     */
    /**
     * Draws the outline of the polygon with the provided pen.
     * @param \SixLabors\ImageSharp\Processing\IImageProcessingContext $source The image this method extends.
     * @param \SixLabors\ImageSharp\Drawing\Processing\IPen $pen The pen.
     * @param \SixLabors\ImageSharp\Drawing\IPath $path The path.
     * @return \SixLabors\ImageSharp\Processing\IImageProcessingContext The  to allow chaining of operations.
     */
    public static function Draw($source, $pen, $path) {}

}
