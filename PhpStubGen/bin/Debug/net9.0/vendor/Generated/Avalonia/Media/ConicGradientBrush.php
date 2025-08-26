<?php
declare(strict_types=1);

namespace Avalonia\Media;

/**
 * Stub generated from .NET type Avalonia.Media.ConicGradientBrush
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Paints an area with a swept circular gradient.
 */
class ConicGradientBrush extends \Avalonia\Media\GradientBrush implements \Avalonia\Media\IConicGradientBrush
{
    /**
     * @var \Avalonia\RelativePoint
     * Gets or sets the center point of the gradient.
     */
    public $Center;

    /**
     * @var float
     * Gets or sets the angle of the start and end of the sweep, measured from above the center point.
     */
    public $Angle;

    /**
     * @return \Avalonia\Media\IImmutableBrush
     */
    public function ToImmutable() {}

    /**
     * @return \Avalonia\RelativePoint
     */
    public function get_Center() {}

    /**
     * @return float
     */
    public function get_Angle() {}

}
