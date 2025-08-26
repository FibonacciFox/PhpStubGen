<?php
declare(strict_types=1);

namespace Avalonia\Platform;

/**
 * Stub generated from .NET type Avalonia.Platform.RenderTargetProperties
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class RenderTargetProperties extends \System\ValueType
{
    /**
     * @var bool
     * Indicates that render target contents are preserved between CreateDrawingContext calls. Notable examples are retained CPU-memory framebuffers and swapchains with DXGI_SWAP_EFFECT_SEQUENTIAL/DXGI_SWAP_EFFECT_FLIP_SEQUENTIAL
     */
    public $RetainsPreviousFrameContents;

    /**
     * @var bool
     * Indicates that the render target can be used without CreateLayer It's currently not true for every render target, since with OpenGL rendering we often use framebuffers without a stencil attachment that is required for clipping with Skia
     */
    public $IsSuitableForDirectRendering;

}
