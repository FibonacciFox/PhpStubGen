<?php
declare(strict_types=1);

namespace Avalonia\Win32\DirectX;

/**
 * Stub generated from .NET type Avalonia.Win32.DirectX.IDirect3D11TexturePlatformSurface
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface IDirect3D11TexturePlatformSurface
{
    /**
     * @param \Avalonia\Platform\IPlatformGraphicsContext $graphicsContext
     * @param \System\IntPtr $d3dDevice
     * @return \Avalonia\Win32\DirectX\IDirect3D11TextureRenderTarget
     */
    public function CreateRenderTarget($graphicsContext, $d3dDevice);

}
