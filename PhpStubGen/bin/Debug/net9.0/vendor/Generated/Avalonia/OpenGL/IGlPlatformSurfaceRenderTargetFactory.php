<?php
declare(strict_types=1);

namespace Avalonia\OpenGL;

/**
 * Stub generated from .NET type Avalonia.OpenGL.IGlPlatformSurfaceRenderTargetFactory
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface IGlPlatformSurfaceRenderTargetFactory
{
    /**
     * @param \Avalonia\OpenGL\IGlContext $context
     * @param \System\Object $surface
     * @return bool
     */
    public function CanRenderToSurface($context, $surface);

    /**
     * @param \Avalonia\OpenGL\IGlContext $context
     * @param \System\Object $surface
     * @return \Avalonia\OpenGL\Surfaces\IGlPlatformSurfaceRenderTarget
     */
    public function CreateRenderTarget($context, $surface);

}
