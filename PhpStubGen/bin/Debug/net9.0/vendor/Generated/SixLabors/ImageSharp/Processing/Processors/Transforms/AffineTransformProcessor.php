<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Processing\Processors\Transforms;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Processing.Processors.Transforms.AffineTransformProcessor
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines an affine transformation applicable on an .
 */
class AffineTransformProcessor extends \SixLabors\ImageSharp\Processing\Processors\CloningImageProcessor
{
    /**
     * @var \SixLabors\ImageSharp\Processing\Processors\Transforms\IResampler
     * Gets the sampler to perform interpolation of the transform operation.
     */
    public $Sampler;

    /**
     * @var \System\Numerics\Matrix3x2
     * Gets the matrix used to supply the affine transform.
     */
    public $TransformMatrix;

    /**
     * @var \SixLabors\ImageSharp\Size
     * Gets the destination size to constrain the transformed image to.
     */
    public $DestinationSize;

}
