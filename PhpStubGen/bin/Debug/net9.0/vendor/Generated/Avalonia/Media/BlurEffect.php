<?php
declare(strict_types=1);

namespace Avalonia\Media;

/**
 * Stub generated from .NET type Avalonia.Media.BlurEffect
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class BlurEffect extends \Avalonia\Media\Effect implements \Avalonia\Media\IBlurEffect, \Avalonia\Media\IMutableEffect
{
    /**
     * @var float
     */
    public $Radius;

    /**
     * @return \Avalonia\Media\IImmutableEffect
     */
    public function ToImmutable() {}

    /**
     * @return float
     */
    public function get_Radius() {}

}
