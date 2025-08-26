<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Processing;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Processing.TransformExtensions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines extensions that allow the application of composable transform operations on an using Mutate/Clone.
 */
abstract class TransformExtensions
{
    /**
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext Transform(\SixLabors\ImageSharp\Processing\IImageProcessingContext $ctx, \SixLabors\ImageSharp\Processing\AffineTransformBuilder $builder, \SixLabors\ImageSharp\Processing\Processors\Transforms\IResampler $sampler)
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext Transform(\SixLabors\ImageSharp\Processing\IImageProcessingContext $ctx, \SixLabors\ImageSharp\Rectangle $sourceRectangle, \SixLabors\ImageSharp\Processing\AffineTransformBuilder $builder, \SixLabors\ImageSharp\Processing\Processors\Transforms\IResampler $sampler)
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext Transform(\SixLabors\ImageSharp\Processing\IImageProcessingContext $ctx, \SixLabors\ImageSharp\Rectangle $sourceRectangle, \System\Numerics\Matrix3x2 $transform, \SixLabors\ImageSharp\Size $targetDimensions, \SixLabors\ImageSharp\Processing\Processors\Transforms\IResampler $sampler)
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext Transform(\SixLabors\ImageSharp\Processing\IImageProcessingContext $source, \SixLabors\ImageSharp\Processing\ProjectiveTransformBuilder $builder)
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext Transform(\SixLabors\ImageSharp\Processing\IImageProcessingContext $ctx, \SixLabors\ImageSharp\Processing\ProjectiveTransformBuilder $builder, \SixLabors\ImageSharp\Processing\Processors\Transforms\IResampler $sampler)
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext Transform(\SixLabors\ImageSharp\Processing\IImageProcessingContext $ctx, \SixLabors\ImageSharp\Rectangle $sourceRectangle, \SixLabors\ImageSharp\Processing\ProjectiveTransformBuilder $builder, \SixLabors\ImageSharp\Processing\Processors\Transforms\IResampler $sampler)
     * @method \SixLabors\ImageSharp\Processing\IImageProcessingContext Transform(\SixLabors\ImageSharp\Processing\IImageProcessingContext $ctx, \SixLabors\ImageSharp\Rectangle $sourceRectangle, \System\Numerics\Matrix4x4 $transform, \SixLabors\ImageSharp\Size $targetDimensions, \SixLabors\ImageSharp\Processing\Processors\Transforms\IResampler $sampler)
     */
    /**
     * Performs an affine transform of an image.
     * @param \SixLabors\ImageSharp\Processing\IImageProcessingContext $source The image to transform.
     * @param \SixLabors\ImageSharp\Processing\AffineTransformBuilder $builder The affine transform builder.
     * @return \SixLabors\ImageSharp\Processing\IImageProcessingContext The
     */
    public static function Transform($source, $builder) {}

}
