<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Drawing\Processing;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Drawing.Processing.DrawLineExtensions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Adds extensions that allow the drawing of lines to the  type.
 */
abstract class DrawLineExtensions
{
    /**
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext DrawLines(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, \SixLabors\ImageSharp\Drawing\Processing\ShapeGraphicsOptions $options, \SixLabors\ImageSharp\Drawing\Processing\IBrush $brush, float $thickness, array $points)
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext DrawLines(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, \SixLabors\ImageSharp\Drawing\Processing\IBrush $brush, float $thickness, array $points)
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext DrawLines(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, \SixLabors\ImageSharp\Color $color, float $thickness, array $points)
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext DrawLines(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, \SixLabors\ImageSharp\Drawing\Processing\ShapeGraphicsOptions $options, \SixLabors\ImageSharp\Color $color, float $thickness, array $points)
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext DrawLines(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, \SixLabors\ImageSharp\Drawing\Processing\ShapeGraphicsOptions $options, \SixLabors\ImageSharp\Drawing\Processing\IPen $pen, array $points)
     */
    /**
     * Draws the provided Points as an open Linear path with the supplied pen
     * @param \SixLabors\ImageSharp\Processing\IImageProcessingContext $source The image this method extends.
     * @param \SixLabors\ImageSharp\Drawing\Processing\IPen $pen The pen.
     * @param array $points The points.
     * @return \SixLabors\ImageSharp\Processing\IImageProcessingContext The  to allow chaining of operations.
     */
    public static function DrawLines($source, $pen, $points) {}

}
