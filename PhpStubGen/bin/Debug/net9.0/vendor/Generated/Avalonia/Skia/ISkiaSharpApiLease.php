<?php
declare(strict_types=1);

namespace Avalonia\Skia;

/**
 * Stub generated from .NET type Avalonia.Skia.ISkiaSharpApiLease
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface ISkiaSharpApiLease extends \System\IDisposable
{
    /**
     * @property \SkiaSharp\SKCanvas $SkCanvas
     * @property \SkiaSharp\GRContext $GrContext
     * @property \SkiaSharp\SKSurface $SkSurface
     * @property float $CurrentOpacity
     */
    /**
     * @return \Avalonia\Skia\ISkiaSharpPlatformGraphicsApiLease
     */
    public function TryLeasePlatformGraphicsApi();

}
