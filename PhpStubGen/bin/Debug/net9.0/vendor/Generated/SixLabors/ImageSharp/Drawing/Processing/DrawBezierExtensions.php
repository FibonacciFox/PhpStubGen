<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Drawing\Processing;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Drawing.Processing.DrawBezierExtensions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Adds extensions that allow the drawing of Bezier paths to the  type.
 */
abstract class DrawBezierExtensions
{
    /**
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext DrawBeziers(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, \SixLabors\ImageSharp\Drawing\Processing\ShapeGraphicsOptions $options, \SixLabors\ImageSharp\Drawing\Processing\IPen $pen, array $points)
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext DrawBeziers(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, \SixLabors\ImageSharp\Drawing\Processing\ShapeGraphicsOptions $options, \SixLabors\ImageSharp\Drawing\Processing\IBrush $brush, float $thickness, array $points)
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext DrawBeziers(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, \SixLabors\ImageSharp\Drawing\Processing\IBrush $brush, float $thickness, array $points)
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext DrawBeziers(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, \SixLabors\ImageSharp\Color $color, float $thickness, array $points)
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext DrawBeziers(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, \SixLabors\ImageSharp\Drawing\Processing\ShapeGraphicsOptions $options, \SixLabors\ImageSharp\Color $color, float $thickness, array $points)
     */
    /**
     * Draws the provided points as an open Bezier path with the supplied pen
     * @param \SixLabors\ImageSharp\Processing\IImageProcessingContext $source The image this method extends.
     * @param \SixLabors\ImageSharp\Drawing\Processing\IPen $pen The pen.
     * @param array $points The points.
     * @return \SixLabors\ImageSharp\Processing\IImageProcessingContext The  to allow chaining of operations.
     */
    public static function DrawBeziers($source, $pen, $points) {}

}
