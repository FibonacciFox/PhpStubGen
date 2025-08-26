<?php
declare(strict_types=1);

namespace Avalonia\Media;

/**
 * Stub generated from .NET type Avalonia.Media.LinearGradientBrush
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A brush that draws with a linear gradient.
 */
class LinearGradientBrush extends \Avalonia\Media\GradientBrush implements \Avalonia\Media\ILinearGradientBrush
{
    /**
     * @var \Avalonia\RelativePoint
     * Gets or sets the start point for the gradient.
     */
    public $StartPoint;

    /**
     * @var \Avalonia\RelativePoint
     * Gets or sets the end point for the gradient.
     */
    public $EndPoint;

    /**
     * @return \Avalonia\Media\IImmutableBrush
     */
    public function ToImmutable() {}

    /**
     * @return \Avalonia\RelativePoint
     */
    public function get_StartPoint() {}

    /**
     * @return \Avalonia\RelativePoint
     */
    public function get_EndPoint() {}

}
