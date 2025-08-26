<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Drawing\Processing;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Drawing.Processing.FillPolygonExtensions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Adds extensions that allow the filling of closed linear polygons to the  type.
 */
abstract class FillPolygonExtensions
{
    /**
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext FillPolygon(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, \SixLabors\ImageSharp\Drawing\Processing\ShapeGraphicsOptions $options, \SixLabors\ImageSharp\Drawing\Processing\IBrush $brush, array $points)
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext FillPolygon(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, \SixLabors\ImageSharp\Drawing\Processing\ShapeGraphicsOptions $options, \SixLabors\ImageSharp\Color $color, array $points)
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext FillPolygon(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, \SixLabors\ImageSharp\Color $color, array $points)
     */
    /**
     * Flood fills the image in the shape of a Linear polygon described by the points
     * @param \SixLabors\ImageSharp\Processing\IImageProcessingContext $source The image this method extends.
     * @param \SixLabors\ImageSharp\Drawing\Processing\IBrush $brush The brush.
     * @param array $points The points.
     * @return \SixLabors\ImageSharp\Processing\IImageProcessingContext The  to allow chaining of operations.
     */
    public static function FillPolygon($source, $brush, $points) {}

}
