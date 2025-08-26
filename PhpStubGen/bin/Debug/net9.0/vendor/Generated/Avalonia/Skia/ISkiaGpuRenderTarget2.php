<?php
declare(strict_types=1);

namespace Avalonia\Skia;

/**
 * Stub generated from .NET type Avalonia.Skia.ISkiaGpuRenderTarget2
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface ISkiaGpuRenderTarget2 extends \Avalonia\Skia\ISkiaGpuRenderTarget
{
    /**
     * @param \Avalonia\PixelSize $pixelSize
     * @return \Avalonia\Skia\ISkiaGpuRenderSession
     */
    public function BeginRenderingSession($pixelSize);

}
