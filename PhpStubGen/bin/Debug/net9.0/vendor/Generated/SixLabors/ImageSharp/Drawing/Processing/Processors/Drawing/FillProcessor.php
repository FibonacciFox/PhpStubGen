<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Drawing\Processing\Processors\Drawing;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Drawing.Processing.Processors.Drawing.FillProcessor
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines a processor to fill an  with the given using blending defined by the given .
 */
class FillProcessor implements \SixLabors\ImageSharp\Processing\Processors\IImageProcessor
{
    /**
     * @var \SixLabors\ImageSharp\Drawing\Processing\IBrush
     * Gets the  used for filling the destination image.
     */
    public $Brush;

    /**
     * @var \SixLabors\ImageSharp\GraphicsOptions
     * Gets the  defining how to blend the brush pixels over the image pixels.
     */
    public $Options;

}
