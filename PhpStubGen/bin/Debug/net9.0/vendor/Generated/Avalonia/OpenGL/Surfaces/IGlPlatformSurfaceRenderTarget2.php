<?php
declare(strict_types=1);

namespace Avalonia\OpenGL\Surfaces;

/**
 * Stub generated from .NET type Avalonia.OpenGL.Surfaces.IGlPlatformSurfaceRenderTarget2
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface IGlPlatformSurfaceRenderTarget2 extends \Avalonia\OpenGL\Surfaces\IGlPlatformSurfaceRenderTargetWithCorruptionInfo
{
    /**
     * @param \Avalonia\PixelSize $expectedPixelSize
     * @return \Avalonia\OpenGL\Surfaces\IGlPlatformSurfaceRenderingSession
     */
    public function BeginDraw($expectedPixelSize);

}
