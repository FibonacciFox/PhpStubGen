<?php
declare(strict_types=1);

namespace Avalonia\Skia;

/**
 * Stub generated from .NET type Avalonia.Skia.ISkiaGpuRenderSession
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Custom render session for Skia render target.
 */
interface ISkiaGpuRenderSession extends \System\IDisposable
{
    /**
     * @property \SkiaSharp\GRContext $GrContext GrContext used by this session.
     * @property \SkiaSharp\SKSurface $SkSurface Canvas that will be used to render.
     * @property float $ScaleFactor Scaling factor.
     * @property \SkiaSharp\GRSurfaceOrigin $SurfaceOrigin
     */
}
