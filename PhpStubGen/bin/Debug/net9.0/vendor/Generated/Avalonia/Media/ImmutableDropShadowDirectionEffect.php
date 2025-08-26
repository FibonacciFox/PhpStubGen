<?php
declare(strict_types=1);

namespace Avalonia\Media;

/**
 * Stub generated from .NET type Avalonia.Media.ImmutableDropShadowDirectionEffect
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class ImmutableDropShadowDirectionEffect implements \Avalonia\Media\IDirectionDropShadowEffect, \Avalonia\Media\IImmutableEffect
{
    /**
     * @var float
     */
    public $OffsetX;

    /**
     * @var float
     */
    public $OffsetY;

    /**
     * @var float
     */
    public $Direction;

    /**
     * @var float
     */
    public $ShadowDepth;

    /**
     * @var float
     */
    public $BlurRadius;

    /**
     * @var \Avalonia\Media\Color
     */
    public $Color;

    /**
     * @var float
     */
    public $Opacity;

    /**
     * @param \Avalonia\Media\IEffect $other
     * @return bool
     */
    public function Equals($other) {}

    /**
     * @return float
     */
    public function get_Direction() {}

    /**
     * @return float
     */
    public function get_ShadowDepth() {}

}
