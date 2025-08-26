<?php
declare(strict_types=1);

namespace Avalonia\Skia;

/**
 * Stub generated from .NET type Avalonia.Skia.ISkiaGpu
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Custom Skia gpu instance.
 */
interface ISkiaGpu extends \Avalonia\Platform\IPlatformGraphicsContext
{
    /**
     * Creates an offscreen render target surface
     * @param \Avalonia\PixelSize $size size in pixels.
     * @param \Avalonia\Skia\ISkiaGpuRenderSession $session An optional custom render session.
     * @return \Avalonia\Skia\ISkiaSurface
     */
    public function TryCreateSurface($size, $session);

}
