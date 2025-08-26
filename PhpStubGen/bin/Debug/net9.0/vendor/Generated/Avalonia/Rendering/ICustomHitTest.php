<?php
declare(strict_types=1);

namespace Avalonia\Rendering;

/**
 * Stub generated from .NET type Avalonia.Rendering.ICustomHitTest
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Allows customization of hit-testing
 */
interface ICustomHitTest
{
    /**
     * @param \Avalonia\Point $point The point to hit test in global coordinate space.
     * @return bool
     */
    public function HitTest($point);

}
