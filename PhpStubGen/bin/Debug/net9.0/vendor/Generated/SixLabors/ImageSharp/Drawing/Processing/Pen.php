<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Drawing\Processing;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Drawing.Processing.Pen
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides a pen that can apply a pattern to a line with a set brush and thickness
 */
class Pen implements \SixLabors\ImageSharp\Drawing\Processing\IPen
{
    /**
     * @var \SixLabors\ImageSharp\Drawing\Processing\IBrush
     */
    public $StrokeFill;

    /**
     * @var float
     */
    public $StrokeWidth;

    /**
     * @return \SixLabors\ImageSharp\Drawing\Processing\IBrush
     */
    public function get_StrokeFill() {}

    /**
     * @return float
     */
    public function get_StrokeWidth() {}

}
