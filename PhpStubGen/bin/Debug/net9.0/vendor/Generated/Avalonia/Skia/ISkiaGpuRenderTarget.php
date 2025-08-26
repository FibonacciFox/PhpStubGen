<?php
declare(strict_types=1);

namespace Avalonia\Skia;

/**
 * Stub generated from .NET type Avalonia.Skia.ISkiaGpuRenderTarget
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Custom Skia render target.
 */
interface ISkiaGpuRenderTarget extends \System\IDisposable
{
    /**
     * @property bool $IsCorrupted
     */
    /**
     * Start rendering to this render target.
     * @return \Avalonia\Skia\ISkiaGpuRenderSession
     */
    public function BeginRenderingSession();

}
