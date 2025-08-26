<?php
declare(strict_types=1);

namespace Avalonia\OpenGL\Surfaces;

/**
 * Stub generated from .NET type Avalonia.OpenGL.Surfaces.IGlPlatformSurface
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface IGlPlatformSurface
{
    /**
     * @param \Avalonia\OpenGL\IGlContext $context
     * @return \Avalonia\OpenGL\Surfaces\IGlPlatformSurfaceRenderTarget
     */
    public function CreateGlRenderTarget($context);

}
