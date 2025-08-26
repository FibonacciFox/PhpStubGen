<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Processing;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Processing.BackgroundColorExtensions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines extension methods to replace the background color of an using Mutate/Clone.
 */
abstract class BackgroundColorExtensions
{
    /**
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext BackgroundColor(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, \SixLabors\ImageSharp\Color $color, \SixLabors\ImageSharp\Rectangle $rectangle)
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext BackgroundColor(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, \SixLabors\ImageSharp\GraphicsOptions $options, \SixLabors\ImageSharp\Color $color)
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext BackgroundColor(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, \SixLabors\ImageSharp\GraphicsOptions $options, \SixLabors\ImageSharp\Color $color, \SixLabors\ImageSharp\Rectangle $rectangle)
     */
    /**
     * Replaces the background color of image with the given one.
     * @param \SixLabors\ImageSharp\Processing\IImageProcessingContext $source The image this method extends.
     * @param \SixLabors\ImageSharp\Color $color The color to set as the background.
     * @return \SixLabors\ImageSharp\Processing\IImageProcessingContext The  to allow chaining of operations.
     */
    public static function BackgroundColor($source, $color) {}

}
