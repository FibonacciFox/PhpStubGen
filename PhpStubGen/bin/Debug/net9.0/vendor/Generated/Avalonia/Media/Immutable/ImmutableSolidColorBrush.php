<?php
declare(strict_types=1);

namespace Avalonia\Media\Immutable;

/**
 * Stub generated from .NET type Avalonia.Media.Immutable.ImmutableSolidColorBrush
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Fills an area with a solid color.
 */
class ImmutableSolidColorBrush implements \Avalonia\Media\IImmutableSolidColorBrush
{
    /**
     * @var \Avalonia\Media\Color
     * Gets the color of the brush.
     */
    public $Color;

    /**
     * @var float
     * Gets the opacity of the brush.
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
     * @method bool Equals(\System\Object $obj)
     */
    /**
     * @param \Avalonia\Media\Immutable\ImmutableSolidColorBrush $other
     * @return bool
     */
    public function Equals($other) {}

    /**
     * @return int
     */
    public function GetHashCode() {}

    /**
     * Returns a string representation of the brush.
     * @return string A string representation of the brush.
     */
    public function ToString() {}

}
