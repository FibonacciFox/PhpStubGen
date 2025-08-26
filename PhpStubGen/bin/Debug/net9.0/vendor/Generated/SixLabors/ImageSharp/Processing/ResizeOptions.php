<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Processing;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Processing.ResizeOptions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The resize options for resizing images against certain modes.
 */
class ResizeOptions
{
    /**
     * @var \SixLabors\ImageSharp\Processing\ResizeMode
     * Gets or sets the resize mode.
     */
    public $Mode;

    /**
     * @var \SixLabors\ImageSharp\Processing\AnchorPositionMode
     * Gets or sets the anchor position.
     */
    public $Position;

    /**
     * @var \SixLabors\ImageSharp\Size
     * Gets or sets the target size.
     */
    public $Size;

    /**
     * @var \SixLabors\ImageSharp\Processing\Processors\Transforms\IResampler
     * Gets or sets the sampler to perform the resize operation.
     */
    public $Sampler;

    /**
     * @var bool
     * Gets or sets a value indicating whether to compress or expand individual pixel colors the value on processing.
     */
    public $Compand;

}
