<?php
declare(strict_types=1);

namespace SkiaSharp;

/**
 * Stub generated from .NET type SkiaSharp.GRBackendRenderTargetDesc
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Wrap an existing render target created by the client in the 3D API with an underlying GRRenderTarget object.
 */
class GRBackendRenderTargetDesc extends \System\ValueType
{
    /**
     * @var int
     * Gets or sets the width in pixels.
     */
    public $Width;

    /**
     * @var int
     * Gets or sets the height in pixels.
     */
    public $Height;

    /**
     * @var \SkiaSharp\GRPixelConfig
     * Gets or sets the color format.
     */
    public $Config;

    /**
     * @var \SkiaSharp\GRSurfaceOrigin
     * Gets or sets the pixel origin.
     */
    public $Origin;

    /**
     * @var int
     * Gets or sets the number of samples per pixel.
     */
    public $SampleCount;

    /**
     * @var int
     * Gets or sets the number of bits of stencil per pixel.
     */
    public $StencilBits;

    /**
     * @var \System\IntPtr
     * Gets or sets the handle to the 3D API object.
     */
    public $RenderTargetHandle;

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
     * @method bool Equals(\System\Object $obj)
     */
    /**
     * To be added.
     * @param \SkiaSharp\GRBackendRenderTargetDesc $obj To be added.
     * @return bool To be added.
     */
    public function Equals($obj) {}

    /**
     * To be added.
     * @return int To be added.
     */
    public function GetHashCode() {}

}
