<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Processing\Processors\Transforms;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Processing.Processors.Transforms.ResizeProcessor
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines an image resizing operation with the given  and dimensional parameters.
 */
class ResizeProcessor extends \SixLabors\ImageSharp\Processing\Processors\CloningImageProcessor
{
    /**
     * @var \SixLabors\ImageSharp\Processing\Processors\Transforms\IResampler
     * Gets the sampler to perform the resize operation.
     */
    public $Sampler;

    /**
     * @var int
     * Gets the destination width.
     */
    public $DestinationWidth;

    /**
     * @var int
     * Gets the destination height.
     */
    public $DestinationHeight;

    /**
     * @var \SixLabors\ImageSharp\Rectangle
     * Gets the resize rectangle.
     */
    public $DestinationRectangle;

    /**
     * @var bool
     * Gets a value indicating whether to compress or expand individual pixel color values on processing.
     */
    public $Compand;

}
