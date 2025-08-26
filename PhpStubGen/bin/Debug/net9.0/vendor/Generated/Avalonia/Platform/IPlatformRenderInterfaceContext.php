<?php
declare(strict_types=1);

namespace Avalonia\Platform;

/**
 * Stub generated from .NET type Avalonia.Platform.IPlatformRenderInterfaceContext
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface IPlatformRenderInterfaceContext extends \Avalonia\Platform\IOptionalFeatureProvider, \System\IDisposable
{
    /**
     * @property bool $IsLost Indicates that the context is no longer usable. This method should be thread-safe
     */
    /**
     * Creates an offscreen render target
     * @param \Avalonia\PixelSize $pixelSize The size, in pixels, of the render target
     * @param float $scaling The scaling which will be reported by IBitmap.Dpi
     * @return \Avalonia\Platform\IDrawingContextLayerImpl
     */
    public function CreateOffscreenRenderTarget($pixelSize, $scaling);

}
