<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Processing;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Processing.RotateExtensions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines extensions that allow the application of rotate operations on an using Mutate/Clone.
 */
abstract class RotateExtensions
{
    /**
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext Rotate(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, float $degrees)
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext Rotate(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, float $degrees, \SixLabors\ImageSharp\Processing\Processors\Transforms\IResampler $sampler)
     */
    /**
     * Rotates and flips an image by the given instructions.
     * @param \SixLabors\ImageSharp\Processing\IImageProcessingContext $source The image to rotate.
     * @param \SixLabors\ImageSharp\Processing\RotateMode $rotateMode The  to perform the rotation.
     * @return \SixLabors\ImageSharp\Processing\IImageProcessingContext The  to allow chaining of operations.
     */
    public static function Rotate($source, $rotateMode) {}

}
