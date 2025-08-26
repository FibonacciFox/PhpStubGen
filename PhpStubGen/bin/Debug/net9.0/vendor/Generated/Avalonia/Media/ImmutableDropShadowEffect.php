<?php
declare(strict_types=1);

namespace Avalonia\Media;

/**
 * Stub generated from .NET type Avalonia.Media.ImmutableDropShadowEffect
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class ImmutableDropShadowEffect implements \Avalonia\Media\IDropShadowEffect, \Avalonia\Media\IImmutableEffect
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
    public function get_OffsetX() {}

    /**
     * @return float
     */
    public function get_OffsetY() {}

    /**
     * @return float
     */
    public function get_BlurRadius() {}

    /**
     * @return \Avalonia\Media\Color
     */
    public function get_Color() {}

    /**
     * @return float
     */
    public function get_Opacity() {}

}
