<?php
declare(strict_types=1);

namespace Avalonia\Platform;

/**
 * Stub generated from .NET type Avalonia.Platform.IDrawingContextLayerImpl
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface IDrawingContextLayerImpl extends \Avalonia\Platform\IRenderTargetBitmapImpl
{
    /**
     * @property bool $CanBlit Returns true if layer supports optimized blit.
     */
    /**
     * Does optimized blit with Src blend mode.
     * @param \Avalonia\Platform\IDrawingContextImpl $context
     * @return void
     */
    public function Blit($context);

}
