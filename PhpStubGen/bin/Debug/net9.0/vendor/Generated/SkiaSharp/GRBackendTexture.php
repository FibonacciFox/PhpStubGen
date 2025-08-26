<?php
declare(strict_types=1);

namespace SkiaSharp;

/**
 * Stub generated from .NET type SkiaSharp.GRBackendTexture
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Wrap an existing texture created by the client in the 3D API.
 */
class GRBackendTexture extends \SkiaSharp\SKObject implements \SkiaSharp\ISKSkipObjectRegistration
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
     * @var bool
     * Gets a value indicating whether this texture is mipmapped.
     */
    public $HasMipMaps;

    /**
     * @var \SkiaSharp\GRBackend
     * Gets the backend for this texture.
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
     * Returns the texture info that this object wraps.
     * @return \SkiaSharp\GRGlTextureInfo Returns the texture info, if this object wraps an OpenGL texture, otherwise an empty info instance.
     */
    public function GetGlTextureInfo() {}

}
