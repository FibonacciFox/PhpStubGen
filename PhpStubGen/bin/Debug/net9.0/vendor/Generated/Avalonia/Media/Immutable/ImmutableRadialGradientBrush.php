<?php
declare(strict_types=1);

namespace Avalonia\Media\Immutable;

/**
 * Stub generated from .NET type Avalonia.Media.Immutable.ImmutableRadialGradientBrush
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A brush that draws with a radial gradient.
 */
class ImmutableRadialGradientBrush extends \Avalonia\Media\Immutable\ImmutableGradientBrush implements \Avalonia\Media\IRadialGradientBrush
{
    /**
     * @var \Avalonia\RelativePoint
     */
    public $Center;

    /**
     * @var \Avalonia\RelativePoint
     */
    public $GradientOrigin;

    /**
     * @var \Avalonia\RelativeScalar
     */
    public $RadiusX;

    /**
     * @var \Avalonia\RelativeScalar
     */
    public $RadiusY;

    /**
     * @var float
     */
    public $Radius;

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
