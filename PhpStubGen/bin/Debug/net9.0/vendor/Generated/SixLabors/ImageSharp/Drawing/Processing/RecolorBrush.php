<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Drawing\Processing;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Drawing.Processing.RecolorBrush
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides an implementation of a brush that can recolor an image
 */
class RecolorBrush implements \SixLabors\ImageSharp\Drawing\Processing\IBrush
{
    /**
     * @var float
     * Gets the threshold.
     */
    public $Threshold;

    /**
     * @var \SixLabors\ImageSharp\Color
     * Gets the source color.
     */
    public $SourceColor;

    /**
     * @var \SixLabors\ImageSharp\Color
     * Gets the target color.
     */
    public $TargetColor;

}
