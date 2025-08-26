<?php
declare(strict_types=1);

namespace Avalonia\Media;

/**
 * Stub generated from .NET type Avalonia.Media.GradientBrush
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Base class for brushes that draw with a gradient.
 */
abstract class GradientBrush extends \Avalonia\Media\Brush implements \Avalonia\Media\IGradientBrush, \Avalonia\Media\IMutableBrush
{
    /**
     * @var \Avalonia\Media\GradientSpreadMethod
     */
    public $SpreadMethod;

    /**
     * @var \Avalonia\Media\GradientStops
     */
    public $GradientStops;

    /**
     * @return \Avalonia\Media\IImmutableBrush
     */
    public function ToImmutable() {}

    /**
     * @return \Avalonia\Media\GradientSpreadMethod
     */
    public function get_SpreadMethod() {}

}
