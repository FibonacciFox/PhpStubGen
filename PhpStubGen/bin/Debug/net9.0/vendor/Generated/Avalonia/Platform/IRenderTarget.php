<?php
declare(strict_types=1);

namespace Avalonia\Platform;

/**
 * Stub generated from .NET type Avalonia.Platform.IRenderTarget
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines a render target
 */
interface IRenderTarget extends \System\IDisposable
{
    /**
     * @property bool $IsCorrupted Indicates if the render target is no longer usable and needs to be recreated
     */
    /**
     * Creates an  for a rendering session.
     * @param bool $useScaledDrawing Apply DPI reported by the render target as a hidden transform matrix
     * @return \Avalonia\Platform\IDrawingContextImpl
     */
    public function CreateDrawingContext($useScaledDrawing);

}
