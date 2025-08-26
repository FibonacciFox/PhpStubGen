<?php
declare(strict_types=1);

namespace SkiaSharp;

/**
 * Stub generated from .NET type SkiaSharp.SKSurface
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents the backend/results of drawing to a canvas.
 */
class SKSurface extends \SkiaSharp\SKObject implements \SkiaSharp\ISKReferenceCounted, \SkiaSharp\ISKSkipObjectRegistration
{
    /**
     * @var \SkiaSharp\SKCanvas
     * Gets the canvas for this surface which can be used for drawing into it.
     */
    public $Canvas;

    /**
     * @var \SkiaSharp\SKSurfaceProps
     * Gets the surface property configuration.
     */
    public $SurfaceProps;

    /**
     * @var \SkiaSharp\SKSurfaceProperties
     * Gets the surface property configuration.
     */
    public $SurfaceProperties;

    /**
     * @var \SkiaSharp\GRRecordingContext
     * To be added.
     */
    public $Context;

    /**
     * @method \SkiaSharp\SKSurface Create(int $width, int $height, \SkiaSharp\SKColorType $colorType, \SkiaSharp\SKAlphaType $alphaType)
     * @method \SkiaSharp\SKSurface Create(int $width, int $height, \SkiaSharp\SKColorType $colorType, \SkiaSharp\SKAlphaType $alphaType, \SkiaSharp\SKSurfaceProps $props)
     * @method \SkiaSharp\SKSurface Create(int $width, int $height, \SkiaSharp\SKColorType $colorType, \SkiaSharp\SKAlphaType $alphaType, \System\IntPtr $pixels, int $rowBytes)
     * @method \SkiaSharp\SKSurface Create(int $width, int $height, \SkiaSharp\SKColorType $colorType, \SkiaSharp\SKAlphaType $alphaType, \System\IntPtr $pixels, int $rowBytes, \SkiaSharp\SKSurfaceProps $props)
     * @method \SkiaSharp\SKSurface Create(\SkiaSharp\SKImageInfo $info, \SkiaSharp\SKSurfaceProps $props)
     * @method \SkiaSharp\SKSurface Create(\SkiaSharp\SKImageInfo $info, int $rowBytes)
     * @method \SkiaSharp\SKSurface Create(\SkiaSharp\SKImageInfo $info, \SkiaSharp\SKSurfaceProperties $props)
     * @method \SkiaSharp\SKSurface Create(\SkiaSharp\SKImageInfo $info, int $rowBytes, \SkiaSharp\SKSurfaceProperties $props)
     * @method \SkiaSharp\SKSurface Create(\SkiaSharp\SKPixmap $pixmap, \SkiaSharp\SKSurfaceProps $props)
     * @method \SkiaSharp\SKSurface Create(\SkiaSharp\SKPixmap $pixmap)
     * @method \SkiaSharp\SKSurface Create(\SkiaSharp\SKPixmap $pixmap, \SkiaSharp\SKSurfaceProperties $props)
     * @method \SkiaSharp\SKSurface Create(\SkiaSharp\SKImageInfo $info, \System\IntPtr $pixels, int $rowBytes, \SkiaSharp\SKSurfaceProps $props)
     * @method \SkiaSharp\SKSurface Create(\SkiaSharp\SKImageInfo $info, \System\IntPtr $pixels)
     * @method \SkiaSharp\SKSurface Create(\SkiaSharp\SKImageInfo $info, \System\IntPtr $pixels, int $rowBytes)
     * @method \SkiaSharp\SKSurface Create(\SkiaSharp\SKImageInfo $info, \System\IntPtr $pixels, int $rowBytes, \SkiaSharp\SKSurfaceReleaseDelegate $releaseProc, \System\Object $context)
     * @method \SkiaSharp\SKSurface Create(\SkiaSharp\SKImageInfo $info, \System\IntPtr $pixels, \SkiaSharp\SKSurfaceProperties $props)
     * @method \SkiaSharp\SKSurface Create(\SkiaSharp\SKImageInfo $info, \System\IntPtr $pixels, int $rowBytes, \SkiaSharp\SKSurfaceProperties $props)
     * @method \SkiaSharp\SKSurface Create(\SkiaSharp\SKImageInfo $info, \System\IntPtr $pixels, int $rowBytes, \SkiaSharp\SKSurfaceReleaseDelegate $releaseProc, \System\Object $context, \SkiaSharp\SKSurfaceProperties $props)
     * @method \SkiaSharp\SKSurface Create(\SkiaSharp\GRContext $context, \SkiaSharp\GRBackendRenderTargetDesc $desc)
     * @method \SkiaSharp\SKSurface Create(\SkiaSharp\GRContext $context, \SkiaSharp\GRBackendRenderTargetDesc $desc, \SkiaSharp\SKSurfaceProps $props)
     * @method \SkiaSharp\SKSurface Create(\SkiaSharp\GRContext $context, \SkiaSharp\GRBackendRenderTarget $renderTarget, \SkiaSharp\SKColorType $colorType)
     * @method \SkiaSharp\SKSurface Create(\SkiaSharp\GRContext $context, \SkiaSharp\GRBackendRenderTarget $renderTarget, \SkiaSharp\GRSurfaceOrigin $origin, \SkiaSharp\SKColorType $colorType)
     * @method \SkiaSharp\SKSurface Create(\SkiaSharp\GRContext $context, \SkiaSharp\GRBackendRenderTarget $renderTarget, \SkiaSharp\GRSurfaceOrigin $origin, \SkiaSharp\SKColorType $colorType, \SkiaSharp\SKColorSpace $colorspace)
     * @method \SkiaSharp\SKSurface Create(\SkiaSharp\GRContext $context, \SkiaSharp\GRBackendRenderTarget $renderTarget, \SkiaSharp\SKColorType $colorType, \SkiaSharp\SKSurfaceProperties $props)
     * @method \SkiaSharp\SKSurface Create(\SkiaSharp\GRContext $context, \SkiaSharp\GRBackendRenderTarget $renderTarget, \SkiaSharp\GRSurfaceOrigin $origin, \SkiaSharp\SKColorType $colorType, \SkiaSharp\SKSurfaceProperties $props)
     * @method \SkiaSharp\SKSurface Create(\SkiaSharp\GRContext $context, \SkiaSharp\GRBackendRenderTarget $renderTarget, \SkiaSharp\GRSurfaceOrigin $origin, \SkiaSharp\SKColorType $colorType, \SkiaSharp\SKColorSpace $colorspace, \SkiaSharp\SKSurfaceProperties $props)
     * @method \SkiaSharp\SKSurface Create(\SkiaSharp\GRRecordingContext $context, \SkiaSharp\GRBackendRenderTarget $renderTarget, \SkiaSharp\SKColorType $colorType)
     * @method \SkiaSharp\SKSurface Create(\SkiaSharp\GRRecordingContext $context, \SkiaSharp\GRBackendRenderTarget $renderTarget, \SkiaSharp\GRSurfaceOrigin $origin, \SkiaSharp\SKColorType $colorType)
     * @method \SkiaSharp\SKSurface Create(\SkiaSharp\GRRecordingContext $context, \SkiaSharp\GRBackendRenderTarget $renderTarget, \SkiaSharp\GRSurfaceOrigin $origin, \SkiaSharp\SKColorType $colorType, \SkiaSharp\SKColorSpace $colorspace)
     * @method \SkiaSharp\SKSurface Create(\SkiaSharp\GRRecordingContext $context, \SkiaSharp\GRBackendRenderTarget $renderTarget, \SkiaSharp\SKColorType $colorType, \SkiaSharp\SKSurfaceProperties $props)
     * @method \SkiaSharp\SKSurface Create(\SkiaSharp\GRRecordingContext $context, \SkiaSharp\GRBackendRenderTarget $renderTarget, \SkiaSharp\GRSurfaceOrigin $origin, \SkiaSharp\SKColorType $colorType, \SkiaSharp\SKSurfaceProperties $props)
     * @method \SkiaSharp\SKSurface Create(\SkiaSharp\GRRecordingContext $context, \SkiaSharp\GRBackendRenderTarget $renderTarget, \SkiaSharp\GRSurfaceOrigin $origin, \SkiaSharp\SKColorType $colorType, \SkiaSharp\SKColorSpace $colorspace, \SkiaSharp\SKSurfaceProperties $props)
     * @method \SkiaSharp\SKSurface Create(\SkiaSharp\GRContext $context, \SkiaSharp\GRGlBackendTextureDesc $desc)
     * @method \SkiaSharp\SKSurface Create(\SkiaSharp\GRContext $context, \SkiaSharp\GRBackendTextureDesc $desc)
     * @method \SkiaSharp\SKSurface Create(\SkiaSharp\GRContext $context, \SkiaSharp\GRGlBackendTextureDesc $desc, \SkiaSharp\SKSurfaceProps $props)
     * @method \SkiaSharp\SKSurface Create(\SkiaSharp\GRContext $context, \SkiaSharp\GRBackendTextureDesc $desc, \SkiaSharp\SKSurfaceProps $props)
     * @method \SkiaSharp\SKSurface Create(\SkiaSharp\GRContext $context, \SkiaSharp\GRBackendTexture $texture, \SkiaSharp\SKColorType $colorType)
     * @method \SkiaSharp\SKSurface Create(\SkiaSharp\GRContext $context, \SkiaSharp\GRBackendTexture $texture, \SkiaSharp\GRSurfaceOrigin $origin, \SkiaSharp\SKColorType $colorType)
     * @method \SkiaSharp\SKSurface Create(\SkiaSharp\GRContext $context, \SkiaSharp\GRBackendTexture $texture, \SkiaSharp\GRSurfaceOrigin $origin, int $sampleCount, \SkiaSharp\SKColorType $colorType)
     * @method \SkiaSharp\SKSurface Create(\SkiaSharp\GRContext $context, \SkiaSharp\GRBackendTexture $texture, \SkiaSharp\GRSurfaceOrigin $origin, int $sampleCount, \SkiaSharp\SKColorType $colorType, \SkiaSharp\SKColorSpace $colorspace)
     * @method \SkiaSharp\SKSurface Create(\SkiaSharp\GRContext $context, \SkiaSharp\GRBackendTexture $texture, \SkiaSharp\SKColorType $colorType, \SkiaSharp\SKSurfaceProperties $props)
     * @method \SkiaSharp\SKSurface Create(\SkiaSharp\GRContext $context, \SkiaSharp\GRBackendTexture $texture, \SkiaSharp\GRSurfaceOrigin $origin, \SkiaSharp\SKColorType $colorType, \SkiaSharp\SKSurfaceProperties $props)
     * @method \SkiaSharp\SKSurface Create(\SkiaSharp\GRContext $context, \SkiaSharp\GRBackendTexture $texture, \SkiaSharp\GRSurfaceOrigin $origin, int $sampleCount, \SkiaSharp\SKColorType $colorType, \SkiaSharp\SKSurfaceProperties $props)
     * @method \SkiaSharp\SKSurface Create(\SkiaSharp\GRContext $context, \SkiaSharp\GRBackendTexture $texture, \SkiaSharp\GRSurfaceOrigin $origin, int $sampleCount, \SkiaSharp\SKColorType $colorType, \SkiaSharp\SKColorSpace $colorspace, \SkiaSharp\SKSurfaceProperties $props)
     * @method \SkiaSharp\SKSurface Create(\SkiaSharp\GRRecordingContext $context, \SkiaSharp\GRBackendTexture $texture, \SkiaSharp\SKColorType $colorType)
     * @method \SkiaSharp\SKSurface Create(\SkiaSharp\GRRecordingContext $context, \SkiaSharp\GRBackendTexture $texture, \SkiaSharp\GRSurfaceOrigin $origin, \SkiaSharp\SKColorType $colorType)
     * @method \SkiaSharp\SKSurface Create(\SkiaSharp\GRRecordingContext $context, \SkiaSharp\GRBackendTexture $texture, \SkiaSharp\GRSurfaceOrigin $origin, int $sampleCount, \SkiaSharp\SKColorType $colorType)
     * @method \SkiaSharp\SKSurface Create(\SkiaSharp\GRRecordingContext $context, \SkiaSharp\GRBackendTexture $texture, \SkiaSharp\GRSurfaceOrigin $origin, int $sampleCount, \SkiaSharp\SKColorType $colorType, \SkiaSharp\SKColorSpace $colorspace)
     * @method \SkiaSharp\SKSurface Create(\SkiaSharp\GRRecordingContext $context, \SkiaSharp\GRBackendTexture $texture, \SkiaSharp\SKColorType $colorType, \SkiaSharp\SKSurfaceProperties $props)
     * @method \SkiaSharp\SKSurface Create(\SkiaSharp\GRRecordingContext $context, \SkiaSharp\GRBackendTexture $texture, \SkiaSharp\GRSurfaceOrigin $origin, \SkiaSharp\SKColorType $colorType, \SkiaSharp\SKSurfaceProperties $props)
     * @method \SkiaSharp\SKSurface Create(\SkiaSharp\GRRecordingContext $context, \SkiaSharp\GRBackendTexture $texture, \SkiaSharp\GRSurfaceOrigin $origin, int $sampleCount, \SkiaSharp\SKColorType $colorType, \SkiaSharp\SKSurfaceProperties $props)
     * @method \SkiaSharp\SKSurface Create(\SkiaSharp\GRRecordingContext $context, \SkiaSharp\GRBackendTexture $texture, \SkiaSharp\GRSurfaceOrigin $origin, int $sampleCount, \SkiaSharp\SKColorType $colorType, \SkiaSharp\SKColorSpace $colorspace, \SkiaSharp\SKSurfaceProperties $props)
     * @method \SkiaSharp\SKSurface Create(\SkiaSharp\GRContext $context, bool $budgeted, \SkiaSharp\SKImageInfo $info, int $sampleCount, \SkiaSharp\SKSurfaceProps $props)
     * @method \SkiaSharp\SKSurface Create(\SkiaSharp\GRContext $context, bool $budgeted, \SkiaSharp\SKImageInfo $info)
     * @method \SkiaSharp\SKSurface Create(\SkiaSharp\GRContext $context, bool $budgeted, \SkiaSharp\SKImageInfo $info, int $sampleCount)
     * @method \SkiaSharp\SKSurface Create(\SkiaSharp\GRContext $context, bool $budgeted, \SkiaSharp\SKImageInfo $info, int $sampleCount, \SkiaSharp\GRSurfaceOrigin $origin)
     * @method \SkiaSharp\SKSurface Create(\SkiaSharp\GRContext $context, bool $budgeted, \SkiaSharp\SKImageInfo $info, \SkiaSharp\SKSurfaceProperties $props)
     * @method \SkiaSharp\SKSurface Create(\SkiaSharp\GRContext $context, bool $budgeted, \SkiaSharp\SKImageInfo $info, int $sampleCount, \SkiaSharp\SKSurfaceProperties $props)
     * @method \SkiaSharp\SKSurface Create(\SkiaSharp\GRContext $context, bool $budgeted, \SkiaSharp\SKImageInfo $info, int $sampleCount, \SkiaSharp\GRSurfaceOrigin $origin, \SkiaSharp\SKSurfaceProperties $props, bool $shouldCreateWithMips)
     * @method \SkiaSharp\SKSurface Create(\SkiaSharp\GRRecordingContext $context, bool $budgeted, \SkiaSharp\SKImageInfo $info)
     * @method \SkiaSharp\SKSurface Create(\SkiaSharp\GRRecordingContext $context, bool $budgeted, \SkiaSharp\SKImageInfo $info, int $sampleCount)
     * @method \SkiaSharp\SKSurface Create(\SkiaSharp\GRRecordingContext $context, bool $budgeted, \SkiaSharp\SKImageInfo $info, int $sampleCount, \SkiaSharp\GRSurfaceOrigin $origin)
     * @method \SkiaSharp\SKSurface Create(\SkiaSharp\GRRecordingContext $context, bool $budgeted, \SkiaSharp\SKImageInfo $info, \SkiaSharp\SKSurfaceProperties $props)
     * @method \SkiaSharp\SKSurface Create(\SkiaSharp\GRRecordingContext $context, bool $budgeted, \SkiaSharp\SKImageInfo $info, int $sampleCount, \SkiaSharp\SKSurfaceProperties $props)
     * @method \SkiaSharp\SKSurface Create(\SkiaSharp\GRRecordingContext $context, bool $budgeted, \SkiaSharp\SKImageInfo $info, int $sampleCount, \SkiaSharp\GRSurfaceOrigin $origin, \SkiaSharp\SKSurfaceProperties $props, bool $shouldCreateWithMips)
     * @method \SkiaSharp\SKSurface CreateAsRenderTarget(\SkiaSharp\GRContext $context, \SkiaSharp\GRBackendTextureDesc $desc)
     * @method \SkiaSharp\SKSurface CreateAsRenderTarget(\SkiaSharp\GRContext $context, \SkiaSharp\GRGlBackendTextureDesc $desc, \SkiaSharp\SKSurfaceProps $props)
     * @method \SkiaSharp\SKSurface CreateAsRenderTarget(\SkiaSharp\GRContext $context, \SkiaSharp\GRBackendTextureDesc $desc, \SkiaSharp\SKSurfaceProps $props)
     * @method \SkiaSharp\SKSurface CreateAsRenderTarget(\SkiaSharp\GRContext $context, \SkiaSharp\GRBackendTexture $texture, \SkiaSharp\SKColorType $colorType)
     * @method \SkiaSharp\SKSurface CreateAsRenderTarget(\SkiaSharp\GRContext $context, \SkiaSharp\GRBackendTexture $texture, \SkiaSharp\GRSurfaceOrigin $origin, \SkiaSharp\SKColorType $colorType)
     * @method \SkiaSharp\SKSurface CreateAsRenderTarget(\SkiaSharp\GRContext $context, \SkiaSharp\GRBackendTexture $texture, \SkiaSharp\GRSurfaceOrigin $origin, int $sampleCount, \SkiaSharp\SKColorType $colorType)
     * @method \SkiaSharp\SKSurface CreateAsRenderTarget(\SkiaSharp\GRContext $context, \SkiaSharp\GRBackendTexture $texture, \SkiaSharp\GRSurfaceOrigin $origin, int $sampleCount, \SkiaSharp\SKColorType $colorType, \SkiaSharp\SKColorSpace $colorspace)
     * @method \SkiaSharp\SKSurface CreateAsRenderTarget(\SkiaSharp\GRContext $context, \SkiaSharp\GRBackendTexture $texture, \SkiaSharp\SKColorType $colorType, \SkiaSharp\SKSurfaceProperties $props)
     * @method \SkiaSharp\SKSurface CreateAsRenderTarget(\SkiaSharp\GRContext $context, \SkiaSharp\GRBackendTexture $texture, \SkiaSharp\GRSurfaceOrigin $origin, \SkiaSharp\SKColorType $colorType, \SkiaSharp\SKSurfaceProperties $props)
     * @method \SkiaSharp\SKSurface CreateAsRenderTarget(\SkiaSharp\GRContext $context, \SkiaSharp\GRBackendTexture $texture, \SkiaSharp\GRSurfaceOrigin $origin, int $sampleCount, \SkiaSharp\SKColorType $colorType, \SkiaSharp\SKSurfaceProperties $props)
     * @method \SkiaSharp\SKSurface CreateAsRenderTarget(\SkiaSharp\GRContext $context, \SkiaSharp\GRBackendTexture $texture, \SkiaSharp\GRSurfaceOrigin $origin, int $sampleCount, \SkiaSharp\SKColorType $colorType, \SkiaSharp\SKColorSpace $colorspace, \SkiaSharp\SKSurfaceProperties $props)
     * @method \SkiaSharp\SKImage Snapshot(\SkiaSharp\SKRectI $bounds)
     * @method bool PeekPixels(\SkiaSharp\SKPixmap $pixmap)
     * @method void Flush(bool $submit, bool $synchronous)
     */
    /**
     * Creates a new surface with the specified image parameters.
     * @param \SkiaSharp\SKImageInfo $info Contains the image configuration parameters.
     * @return \SkiaSharp\SKSurface Returns the new surface if it could be created and the configuration is supported, otherwise .
     */
    public static function Create($info) {}

    /**
     * Wraps a pre-existing backend OpenGL texture as a surface.
     * @param \SkiaSharp\GRContext $context The graphics context.
     * @param \SkiaSharp\GRGlBackendTextureDesc $desc The description of the existing OpenGL texture.
     * @return \SkiaSharp\SKSurface Returns the new surface if it could be created and the configuration is supported, otherwise .
     */
    public static function CreateAsRenderTarget($context, $desc) {}

    /**
     * Creates a new surface without any backing pixels.
     * @param int $width The desired width for the surface.
     * @param int $height The desired height for the surface.
     * @return \SkiaSharp\SKSurface Returns the new surface if it could be created, otherwise .
     */
    public static function CreateNull($width, $height) {}

    /**
     * Takes a snapshot of the surface and returns it as an image.
     * @return \SkiaSharp\SKImage An  that contains a snapshot of the current image.
     */
    public function Snapshot() {}

    /**
     * Draws the current surface on the specified canvas.
     * @param \SkiaSharp\SKCanvas $canvas The canvas to draw on.
     * @param float $x The destination x-coordinate for the surface.
     * @param float $y The destination y-coordinate for the surface.
     * @param \SkiaSharp\SKPaint $paint The paint to use when drawing the surface, or .
     * @return void
     */
    public function Draw($canvas, $x, $y, $paint) {}

    /**
     * Returns the pixels, if they are available.
     * @return \SkiaSharp\SKPixmap Returns the pixels, if they are available, otherwise .
     */
    public function PeekPixels() {}

    /**
     * Copies the pixels from the surface into the specified buffer.
     * @param \SkiaSharp\SKImageInfo $dstInfo The image information describing the destination pixel buffer.
     * @param \System\IntPtr $dstPixels The pixel buffer to read the pixel data into.
     * @param int $dstRowBytes The number of bytes in each row of in the destination buffer.
     * @param int $srcX The source x-coordinate to start reading from.
     * @param int $srcY The source y-coordinate to start reading from.
     * @return bool Returns  if the pixels were read, or  if there was an error.
     */
    public function ReadPixels($dstInfo, $dstPixels, $dstRowBytes, $srcX, $srcY) {}

    /**
     * To be added.
     * @return void
     */
    public function Flush() {}

    /**
     * @return \System\IntPtr
     */
    public function get_Handle() {}

}
