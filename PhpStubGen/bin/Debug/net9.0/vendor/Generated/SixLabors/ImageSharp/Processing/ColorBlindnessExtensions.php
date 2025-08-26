<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Processing;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Processing.ColorBlindnessExtensions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines extensions that simulate the effects of various color blindness disorders on an using Mutate/Clone.
 */
abstract class ColorBlindnessExtensions
{
    /**
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext ColorBlindness(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, \SixLabors\ImageSharp\Processing\ColorBlindnessMode $colorBlindnessMode, \SixLabors\ImageSharp\Rectangle $rectangle)
     */
    /**
     * Applies the given colorblindness simulator to the image.
     * @param \SixLabors\ImageSharp\Processing\IImageProcessingContext $source The image this method extends.
     * @param \SixLabors\ImageSharp\Processing\ColorBlindnessMode $colorBlindness The type of color blindness simulator to apply.
     * @return \SixLabors\ImageSharp\Processing\IImageProcessingContext The  to allow chaining of operations.
     */
    public static function ColorBlindness($source, $colorBlindness) {}

}
