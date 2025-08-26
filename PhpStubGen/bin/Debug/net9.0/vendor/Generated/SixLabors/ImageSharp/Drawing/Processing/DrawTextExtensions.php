<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Drawing\Processing;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Drawing.Processing.DrawTextExtensions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Adds extensions that allow the drawing of text to the  type.
 */
abstract class DrawTextExtensions
{
    /**
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext DrawText(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, \SixLabors\ImageSharp\Drawing\Processing\TextGraphicsOptions $options, string $text, \SixLabors\Fonts\Font $font, \SixLabors\ImageSharp\Color $color, \SixLabors\ImageSharp\PointF $location)
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext DrawText(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, string $text, \SixLabors\Fonts\Font $font, \SixLabors\ImageSharp\Drawing\Processing\IBrush $brush, \SixLabors\ImageSharp\PointF $location)
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext DrawText(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, \SixLabors\ImageSharp\Drawing\Processing\TextGraphicsOptions $options, string $text, \SixLabors\Fonts\Font $font, \SixLabors\ImageSharp\Drawing\Processing\IBrush $brush, \SixLabors\ImageSharp\PointF $location)
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext DrawText(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, string $text, \SixLabors\Fonts\Font $font, \SixLabors\ImageSharp\Drawing\Processing\IPen $pen, \SixLabors\ImageSharp\PointF $location)
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext DrawText(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, \SixLabors\ImageSharp\Drawing\Processing\TextGraphicsOptions $options, string $text, \SixLabors\Fonts\Font $font, \SixLabors\ImageSharp\Drawing\Processing\IPen $pen, \SixLabors\ImageSharp\PointF $location)
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext DrawText(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, string $text, \SixLabors\Fonts\Font $font, \SixLabors\ImageSharp\Drawing\Processing\IBrush $brush, \SixLabors\ImageSharp\Drawing\Processing\IPen $pen, \SixLabors\ImageSharp\PointF $location)
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext DrawText(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, \SixLabors\ImageSharp\Drawing\Processing\TextGraphicsOptions $options, string $text, \SixLabors\Fonts\Font $font, \SixLabors\ImageSharp\Drawing\Processing\IBrush $brush, \SixLabors\ImageSharp\Drawing\Processing\IPen $pen, \SixLabors\ImageSharp\PointF $location)
     */
    /**
     * Draws the text onto the image filled via the brush.
     * @param \SixLabors\ImageSharp\Processing\IImageProcessingContext $source The image this method extends.
     * @param string $text The text.
     * @param \SixLabors\Fonts\Font $font The font.
     * @param \SixLabors\ImageSharp\Color $color The color.
     * @param \SixLabors\ImageSharp\PointF $location The location.
     * @return \SixLabors\ImageSharp\Processing\IImageProcessingContext The .
     */
    public static function DrawText($source, $text, $font, $color, $location) {}

}
