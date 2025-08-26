<?php
declare(strict_types=1);

namespace Avalonia\Media\Immutable;

/**
 * Stub generated from .NET type Avalonia.Media.Immutable.ImmutableLinearGradientBrush
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A brush that draws with a linear gradient.
 */
class ImmutableLinearGradientBrush extends \Avalonia\Media\Immutable\ImmutableGradientBrush implements \Avalonia\Media\ILinearGradientBrush
{
    /**
     * @var \Avalonia\RelativePoint
     */
    public $StartPoint;

    /**
     * @var \Avalonia\RelativePoint
     */
    public $EndPoint;

    /**
     * @return \Avalonia\RelativePoint
     */
    public function get_StartPoint() {}

    /**
     * @return \Avalonia\RelativePoint
     */
    public function get_EndPoint() {}

}
