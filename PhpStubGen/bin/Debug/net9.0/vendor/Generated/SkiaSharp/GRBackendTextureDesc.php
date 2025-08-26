<?php
declare(strict_types=1);

namespace SkiaSharp;

/**
 * Stub generated from .NET type SkiaSharp.GRBackendTextureDesc
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Wrap an existing texture created by the client in the 3D API with an underlying GRTexture object.
 */
class GRBackendTextureDesc extends \System\ValueType
{
    /**
     * @var \SkiaSharp\GRBackendTextureDescFlags
     * Gets or sets additional options about the texture.
     */
    public $Flags;

    /**
     * @var \SkiaSharp\GRSurfaceOrigin
     * Gets or sets the pixel origin.
     */
    public $Origin;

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
     * @var int
     * Gets or sets the number of samples per pixel.
     */
    public $SampleCount;

    /**
     * @var \System\IntPtr
     * Gets or sets the handle to the 3D API object.
     */
    public $TextureHandle;

    /**
     * @var \SkiaSharp\SKSizeI
     * To be added.
     */
    public $Size;

    /**
     * @var \SkiaSharp\SKRectI
     * To be added.
     */
    public $Rect;

    /**
     * @method bool Equals(\System\Object $obj)
     */
    /**
     * To be added.
     * @param \SkiaSharp\GRBackendTextureDesc $obj To be added.
     * @return bool To be added.
     */
    public function Equals($obj) {}

    /**
     * To be added.
     * @return int To be added.
     */
    public function GetHashCode() {}

}
