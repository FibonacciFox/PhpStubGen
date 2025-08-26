<?php
declare(strict_types=1);

namespace Avalonia\Controls\Platform\Surfaces;

/**
 * Stub generated from .NET type Avalonia.Controls.Platform.Surfaces.IFramebufferRenderTarget
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface IFramebufferRenderTarget extends \System\IDisposable
{
    /**
     * Provides a framebuffer descriptor for drawing.
     * @return \Avalonia\Platform\ILockedFramebuffer
     */
    public function Lock();

}
