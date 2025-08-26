<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Processing;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Processing.SaturateExtensions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines extensions that allow the alteration of the saturation component of an using Mutate/Clone.
 */
abstract class SaturateExtensions
{
    /**
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext Saturate(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, float $amount, \SixLabors\ImageSharp\Rectangle $rectangle)
     */
    /**
     * Alters the saturation component of the image.
     * @param \SixLabors\ImageSharp\Processing\IImageProcessingContext $source The image this method extends.
     * @param float $amount The proportion of the conversion. Must be greater than or equal to 0.
     * @return \SixLabors\ImageSharp\Processing\IImageProcessingContext The  to allow chaining of operations.
     */
    public static function Saturate($source, $amount) {}

}
