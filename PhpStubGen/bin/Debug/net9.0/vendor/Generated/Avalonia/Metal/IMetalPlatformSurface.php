<?php
declare(strict_types=1);

namespace Avalonia\Metal;

/**
 * Stub generated from .NET type Avalonia.Metal.IMetalPlatformSurface
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface IMetalPlatformSurface
{
    /**
     * @param \Avalonia\Metal\IMetalDevice $device
     * @return \Avalonia\Metal\IMetalPlatformSurfaceRenderTarget
     */
    public function CreateMetalRenderTarget($device);

}
