<?php
declare(strict_types=1);

namespace Avalonia\Media;

/**
 * Stub generated from .NET type Avalonia.Media.ImmutableBlurEffect
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class ImmutableBlurEffect implements \Avalonia\Media\IBlurEffect, \Avalonia\Media\IImmutableEffect
{
    /**
     * @var float
     */
    public $Radius;

    /**
     * @param \Avalonia\Media\IEffect $other
     * @return bool
     */
    public function Equals($other) {}

    /**
     * @return float
     */
    public function get_Radius() {}

}
