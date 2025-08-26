<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Drawing\Processing\Processors\Drawing;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Drawing.Processing.Processors.Drawing.FillPathProcessor
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines a processor to fill  pixels withing a given with the given  and blending defined by the given .
 */
class FillPathProcessor implements \SixLabors\ImageSharp\Processing\Processors\IImageProcessor
{
    /**
     * @var \SixLabors\ImageSharp\Drawing\Processing\IBrush
     * Gets the  used for filling the destination image.
     */
    public $Brush;

    /**
     * @var \SixLabors\ImageSharp\Drawing\IPath
     * Gets the region that this processor applies to.
     */
    public $Shape;

    /**
     * @var \SixLabors\ImageSharp\Drawing\Processing\ShapeGraphicsOptions
     * Gets the  defining how to blend the brush pixels over the image pixels.
     */
    public $Options;

}
