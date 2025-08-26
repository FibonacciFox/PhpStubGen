<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Processing;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Processing.ResizeExtensions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines extensions that allow the application of resize operations on an using Mutate/Clone.
 */
abstract class ResizeExtensions
{
    /**
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext Resize(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, \SixLabors\ImageSharp\Size $size, bool $compand)
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext Resize(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, int $width, int $height)
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext Resize(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, int $width, int $height, bool $compand)
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext Resize(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, int $width, int $height, \SixLabors\ImageSharp\Processing\Processors\Transforms\IResampler $sampler)
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext Resize(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, \SixLabors\ImageSharp\Size $size, \SixLabors\ImageSharp\Processing\Processors\Transforms\IResampler $sampler, bool $compand)
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext Resize(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, int $width, int $height, \SixLabors\ImageSharp\Processing\Processors\Transforms\IResampler $sampler, bool $compand)
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext Resize(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, int $width, int $height, \SixLabors\ImageSharp\Processing\Processors\Transforms\IResampler $sampler, \SixLabors\ImageSharp\Rectangle $sourceRectangle, \SixLabors\ImageSharp\Rectangle $targetRectangle, bool $compand)
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext Resize(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, int $width, int $height, \SixLabors\ImageSharp\Processing\Processors\Transforms\IResampler $sampler, \SixLabors\ImageSharp\Rectangle $targetRectangle, bool $compand)
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext Resize(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, \SixLabors\ImageSharp\Processing\ResizeOptions $options)
     */
    /**
     * Resizes an image to the given .
     * @param \SixLabors\ImageSharp\Processing\IImageProcessingContext $source The image to resize.
     * @param \SixLabors\ImageSharp\Size $size The target image size.
     * @return \SixLabors\ImageSharp\Processing\IImageProcessingContext The  to allow chaining of operations.
     */
    public static function Resize($source, $size) {}

}
