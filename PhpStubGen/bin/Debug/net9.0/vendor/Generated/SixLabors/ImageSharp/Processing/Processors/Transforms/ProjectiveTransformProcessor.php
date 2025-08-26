<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Processing\Processors\Transforms;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Processing.Processors.Transforms.ProjectiveTransformProcessor
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines a projective transformation applicable to an .
 */
class ProjectiveTransformProcessor extends \SixLabors\ImageSharp\Processing\Processors\CloningImageProcessor
{
    /**
     * @var \SixLabors\ImageSharp\Processing\Processors\Transforms\IResampler
     * Gets the sampler to perform interpolation of the transform operation.
     */
    public $Sampler;

    /**
     * @var \System\Numerics\Matrix4x4
     * Gets the matrix used to supply the projective transform.
     */
    public $TransformMatrix;

    /**
     * @var \SixLabors\ImageSharp\Size
     * Gets the destination size to constrain the transformed image to.
     */
    public $DestinationSize;

}
