<?php
declare(strict_types=1);

namespace Avalonia\Skia\Metal;

/**
 * Stub generated from .NET type Avalonia.Skia.Metal.SkiaMetalGpu.SkiaMetalRenderTarget
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class SkiaMetalRenderTarget implements \Avalonia\Skia\ISkiaGpuRenderTarget
{
    /**
     * @var bool
     */
    public $IsCorrupted;

    /**
     * @return void
     */
    public function Dispose() {}

    /**
     * @return \Avalonia\Skia\ISkiaGpuRenderSession
     */
    public function BeginRenderingSession() {}

    /**
     * @return bool
     */
    public function get_IsCorrupted() {}

}
