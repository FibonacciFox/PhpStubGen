<?php
declare(strict_types=1);

namespace Avalonia\Media;

/**
 * Stub generated from .NET type Avalonia.Media.DropShadowEffect
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class DropShadowEffect extends \Avalonia\Media\DropShadowEffectBase implements \Avalonia\Media\IDropShadowEffect, \Avalonia\Media\IMutableEffect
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
     * @return \Avalonia\Media\IImmutableEffect
     */
    public function ToImmutable() {}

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
