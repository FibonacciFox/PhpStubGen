<?php
declare(strict_types=1);

namespace SkiaSharp;

/**
 * Stub generated from .NET type SkiaSharp.GRBackendRenderTarget
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Wrap an existing render target created by the client in the 3D API.
 */
class GRBackendRenderTarget extends \SkiaSharp\SKObject implements \SkiaSharp\ISKSkipObjectRegistration
{
    /**
     * @var bool
     * Gets a value indicating whether or not the  was initialized.
     */
    public $IsValid;

    /**
     * @var int
     * Gets the width in pixels.
     */
    public $Width;

    /**
     * @var int
     * Gets the height in pixels.
     */
    public $Height;

    /**
     * @var int
     * Gets the number of samples per pixel.
     */
    public $SampleCount;

    /**
     * @var int
     * Gets the number of bits of stencil per-pixel.
     */
    public $StencilBits;

    /**
     * @var \SkiaSharp\GRBackend
     * Gets the backend for this render target.
     */
    public $Backend;

    /**
     * @var \SkiaSharp\SKSizeI
     * Gets the current size of the 3D API object.
     */
    public $Size;

    /**
     * @var \SkiaSharp\SKRectI
     * Gets a rectangle with the current width and height.
     */
    public $Rect;

    /**
     * Returns the framebuffer info that this object wraps.
     * @return \SkiaSharp\GRGlFramebufferInfo Returns the framebuffer info, if this object wraps an OpenGL framebuffer, otherwise an empty info instance.
     */
    public function GetGlFramebufferInfo() {}

}
