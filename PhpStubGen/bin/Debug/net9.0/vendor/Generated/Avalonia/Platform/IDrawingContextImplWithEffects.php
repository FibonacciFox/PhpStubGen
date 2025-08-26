<?php
declare(strict_types=1);

namespace Avalonia\Platform;

/**
 * Stub generated from .NET type Avalonia.Platform.IDrawingContextImplWithEffects
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface IDrawingContextImplWithEffects
{
    /**
     * @param \Avalonia\Media\IEffect $effect
     * @return void
     */
    public function PushEffect($effect);

    /**
     * @return void
     */
    public function PopEffect();

}
