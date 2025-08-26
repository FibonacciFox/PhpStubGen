<?php
declare(strict_types=1);

namespace Avalonia\Media;

/**
 * Stub generated from .NET type Avalonia.Media.DropShadowDirectionEffect
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * This class is compatible with WPF's DropShadowEffect and provides Direction and ShadowDepth properties instead of OffsetX/OffsetY
 */
class DropShadowDirectionEffect extends \Avalonia\Media\DropShadowEffectBase implements \Avalonia\Media\IDirectionDropShadowEffect, \Avalonia\Media\IMutableEffect
{
    /**
     * @var float
     */
    public $ShadowDepth;

    /**
     * @var float
     */
    public $Direction;

    /**
     * @var float
     */
    public $OffsetX;

    /**
     * @var float
     */
    public $OffsetY;

    /**
     * @return \Avalonia\Media\IImmutableEffect
     */
    public function ToImmutable() {}

    /**
     * @return float
     */
    public function get_Direction() {}

    /**
     * @return float
     */
    public function get_ShadowDepth() {}

}
