<?php
declare(strict_types=1);

namespace Avalonia\Media;

/**
 * Stub generated from .NET type Avalonia.Media.RadialGradientBrush
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Paints an area with a radial gradient.
 */
class RadialGradientBrush extends \Avalonia\Media\GradientBrush implements \Avalonia\Media\IRadialGradientBrush
{
    /**
     * @var \Avalonia\RelativePoint
     * Gets or sets the start point for the gradient.
     */
    public $Center;

    /**
     * @var \Avalonia\RelativePoint
     * Gets or sets the location of the two-dimensional focal point that defines the beginning of the gradient.
     */
    public $GradientOrigin;

    /**
     * @var \Avalonia\RelativeScalar
     * Gets or sets the horizontal radius of the outermost circle of the radial gradient.
     */
    public $RadiusX;

    /**
     * @var \Avalonia\RelativeScalar
     * Gets or sets the vertical radius of the outermost circle of the radial gradient.
     */
    public $RadiusY;

    /**
     * @var float
     * Gets or sets the horizontal and vertical radius of the outermost circle of the radial gradient.
     */
    public $Radius;

    /**
     * @return \Avalonia\Media\IImmutableBrush
     */
    public function ToImmutable() {}

    /**
     * @return \Avalonia\RelativePoint
     */
    public function get_Center() {}

    /**
     * @return \Avalonia\RelativePoint
     */
    public function get_GradientOrigin() {}

    /**
     * @return float
     */
    public function get_Radius() {}

    /**
     * @return \Avalonia\RelativeScalar
     */
    public function get_RadiusX() {}

    /**
     * @return \Avalonia\RelativeScalar
     */
    public function get_RadiusY() {}

}
