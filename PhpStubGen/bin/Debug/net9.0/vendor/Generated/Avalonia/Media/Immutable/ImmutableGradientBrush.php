<?php
declare(strict_types=1);

namespace Avalonia\Media\Immutable;

/**
 * Stub generated from .NET type Avalonia.Media.Immutable.ImmutableGradientBrush
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A brush that draws with a gradient.
 */
abstract class ImmutableGradientBrush implements \Avalonia\Media\IGradientBrush, \Avalonia\Media\IImmutableBrush
{
    /**
     * @var float
     */
    public $Opacity;

    /**
     * @var \Avalonia\Media\ITransform
     * Gets the transform of the brush.
     */
    public $Transform;

    /**
     * @var \Avalonia\RelativePoint
     * Gets the transform origin of the brush
     */
    public $TransformOrigin;

    /**
     * @var \Avalonia\Media\GradientSpreadMethod
     */
    public $SpreadMethod;

    /**
     * @return \Avalonia\Media\GradientSpreadMethod
     */
    public function get_SpreadMethod() {}

}
