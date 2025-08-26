<?php
declare(strict_types=1);

namespace SkiaSharp;

/**
 * Stub generated from .NET type SkiaSharp.SKImage
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * An abstraction for drawing a rectangle of pixels.
 */
class SKImage extends \SkiaSharp\SKObject implements \SkiaSharp\ISKReferenceCounted
{
    /**
     * @var int
     * Gets the image width.
     */
    public $Width;

    /**
     * @var int
     * Gets the image height.
     */
    public $Height;

    /**
     * @var int
     * Gets the unique ID associated with the image.
     */
    public $UniqueId;

    /**
     * @var \SkiaSharp\SKAlphaType
     * Gets the configured  for the bitmap.
     */
    public $AlphaType;

    /**
     * @var \SkiaSharp\SKColorType
     * Gets the image color type.
     */
    public $ColorType;

    /**
     * @var \SkiaSharp\SKColorSpace
     * Gets the image color space.
     */
    public $ColorSpace;

    /**
     * @var bool
     * Gets a value indicating whether the image will be drawn as a mask, with no intrinsic color of its own
     */
    public $IsAlphaOnly;

    /**
     * @var \SkiaSharp\SKData
     * Gets the encoded image pixels as a , if the image was created from supported encoded stream format.
     */
    public $EncodedData;

    /**
     * @var \SkiaSharp\SKImageInfo
     * To be added.
     */
    public $Info;

    /**
     * @var bool
     * Gets a value indicating whether the image is texture backed.
     */
    public $IsTextureBacked;

    /**
     * @var bool
     * Gets a value indicating whether the image is backed by an image-generator or other source that creates (and caches) its pixels / texture on-demand.
     */
    public $IsLazyGenerated;

    /**
     * @method \SkiaSharp\SKImage FromPixelCopy(\SkiaSharp\SKImageInfo $info, \SkiaSharp\SKStream $pixels)
     * @method \SkiaSharp\SKImage FromPixelCopy(\SkiaSharp\SKImageInfo $info, \SkiaSharp\SKStream $pixels, int $rowBytes)
     * @method \SkiaSharp\SKImage FromPixelCopy(\SkiaSharp\SKImageInfo $info, \System\IO\Stream $pixels)
     * @method \SkiaSharp\SKImage FromPixelCopy(\SkiaSharp\SKImageInfo $info, \System\IO\Stream $pixels, int $rowBytes)
     * @method \SkiaSharp\SKImage FromPixelCopy(\SkiaSharp\SKImageInfo $info, array $pixels)
     * @method \SkiaSharp\SKImage FromPixelCopy(\SkiaSharp\SKImageInfo $info, array $pixels, int $rowBytes)
     * @method \SkiaSharp\SKImage FromPixelCopy(\SkiaSharp\SKImageInfo $info, \System\IntPtr $pixels)
     * @method \SkiaSharp\SKImage FromPixelCopy(\SkiaSharp\SKImageInfo $info, \System\IntPtr $pixels, int $rowBytes)
     * @method \SkiaSharp\SKImage FromPixelCopy(\SkiaSharp\SKImageInfo $info, \System\IntPtr $pixels, int $rowBytes, \SkiaSharp\SKColorTable $ctable)
     * @method \SkiaSharp\SKImage FromPixels(\SkiaSharp\SKImageInfo $info, \SkiaSharp\SKData $data)
     * @method \SkiaSharp\SKImage FromPixels(\SkiaSharp\SKImageInfo $info, \SkiaSharp\SKData $data, int $rowBytes)
     * @method \SkiaSharp\SKImage FromPixels(\SkiaSharp\SKImageInfo $info, \System\IntPtr $pixels)
     * @method \SkiaSharp\SKImage FromPixels(\SkiaSharp\SKImageInfo $info, \System\IntPtr $pixels, int $rowBytes)
     * @method \SkiaSharp\SKImage FromPixels(\SkiaSharp\SKPixmap $pixmap, \SkiaSharp\SKImageRasterReleaseDelegate $releaseProc)
     * @method \SkiaSharp\SKImage FromPixels(\SkiaSharp\SKPixmap $pixmap, \SkiaSharp\SKImageRasterReleaseDelegate $releaseProc, \System\Object $releaseContext)
     * @method \SkiaSharp\SKImage FromEncodedData(\SkiaSharp\SKData $data, \SkiaSharp\SKRectI $subset)
     * @method \SkiaSharp\SKImage FromEncodedData(array $data)
     * @method \SkiaSharp\SKImage FromEncodedData(\SkiaSharp\SKStream $data)
     * @method \SkiaSharp\SKImage FromEncodedData(\System\IO\Stream $data)
     * @method \SkiaSharp\SKImage FromEncodedData(string $filename)
     * @method \SkiaSharp\SKImage FromTexture(\SkiaSharp\GRContext $context, \SkiaSharp\GRBackendTextureDesc $desc, \SkiaSharp\SKAlphaType $alpha)
     * @method \SkiaSharp\SKImage FromTexture(\SkiaSharp\GRContext $context, \SkiaSharp\GRBackendTextureDesc $desc, \SkiaSharp\SKAlphaType $alpha, \SkiaSharp\SKImageTextureReleaseDelegate $releaseProc)
     * @method \SkiaSharp\SKImage FromTexture(\SkiaSharp\GRContext $context, \SkiaSharp\GRBackendTextureDesc $desc, \SkiaSharp\SKAlphaType $alpha, \SkiaSharp\SKImageTextureReleaseDelegate $releaseProc, \System\Object $releaseContext)
     * @method \SkiaSharp\SKImage FromTexture(\SkiaSharp\GRContext $context, \SkiaSharp\GRGlBackendTextureDesc $desc)
     * @method \SkiaSharp\SKImage FromTexture(\SkiaSharp\GRContext $context, \SkiaSharp\GRGlBackendTextureDesc $desc, \SkiaSharp\SKAlphaType $alpha)
     * @method \SkiaSharp\SKImage FromTexture(\SkiaSharp\GRContext $context, \SkiaSharp\GRGlBackendTextureDesc $desc, \SkiaSharp\SKAlphaType $alpha, \SkiaSharp\SKImageTextureReleaseDelegate $releaseProc)
     * @method \SkiaSharp\SKImage FromTexture(\SkiaSharp\GRContext $context, \SkiaSharp\GRGlBackendTextureDesc $desc, \SkiaSharp\SKAlphaType $alpha, \SkiaSharp\SKImageTextureReleaseDelegate $releaseProc, \System\Object $releaseContext)
     * @method \SkiaSharp\SKImage FromTexture(\SkiaSharp\GRContext $context, \SkiaSharp\GRBackendTexture $texture, \SkiaSharp\SKColorType $colorType)
     * @method \SkiaSharp\SKImage FromTexture(\SkiaSharp\GRContext $context, \SkiaSharp\GRBackendTexture $texture, \SkiaSharp\GRSurfaceOrigin $origin, \SkiaSharp\SKColorType $colorType)
     * @method \SkiaSharp\SKImage FromTexture(\SkiaSharp\GRContext $context, \SkiaSharp\GRBackendTexture $texture, \SkiaSharp\GRSurfaceOrigin $origin, \SkiaSharp\SKColorType $colorType, \SkiaSharp\SKAlphaType $alpha)
     * @method \SkiaSharp\SKImage FromTexture(\SkiaSharp\GRContext $context, \SkiaSharp\GRBackendTexture $texture, \SkiaSharp\GRSurfaceOrigin $origin, \SkiaSharp\SKColorType $colorType, \SkiaSharp\SKAlphaType $alpha, \SkiaSharp\SKColorSpace $colorspace)
     * @method \SkiaSharp\SKImage FromTexture(\SkiaSharp\GRContext $context, \SkiaSharp\GRBackendTexture $texture, \SkiaSharp\GRSurfaceOrigin $origin, \SkiaSharp\SKColorType $colorType, \SkiaSharp\SKAlphaType $alpha, \SkiaSharp\SKColorSpace $colorspace, \SkiaSharp\SKImageTextureReleaseDelegate $releaseProc)
     * @method \SkiaSharp\SKImage FromTexture(\SkiaSharp\GRContext $context, \SkiaSharp\GRBackendTexture $texture, \SkiaSharp\GRSurfaceOrigin $origin, \SkiaSharp\SKColorType $colorType, \SkiaSharp\SKAlphaType $alpha, \SkiaSharp\SKColorSpace $colorspace, \SkiaSharp\SKImageTextureReleaseDelegate $releaseProc, \System\Object $releaseContext)
     * @method \SkiaSharp\SKImage FromTexture(\SkiaSharp\GRRecordingContext $context, \SkiaSharp\GRBackendTexture $texture, \SkiaSharp\SKColorType $colorType)
     * @method \SkiaSharp\SKImage FromTexture(\SkiaSharp\GRRecordingContext $context, \SkiaSharp\GRBackendTexture $texture, \SkiaSharp\GRSurfaceOrigin $origin, \SkiaSharp\SKColorType $colorType)
     * @method \SkiaSharp\SKImage FromTexture(\SkiaSharp\GRRecordingContext $context, \SkiaSharp\GRBackendTexture $texture, \SkiaSharp\GRSurfaceOrigin $origin, \SkiaSharp\SKColorType $colorType, \SkiaSharp\SKAlphaType $alpha)
     * @method \SkiaSharp\SKImage FromTexture(\SkiaSharp\GRRecordingContext $context, \SkiaSharp\GRBackendTexture $texture, \SkiaSharp\GRSurfaceOrigin $origin, \SkiaSharp\SKColorType $colorType, \SkiaSharp\SKAlphaType $alpha, \SkiaSharp\SKColorSpace $colorspace)
     * @method \SkiaSharp\SKImage FromTexture(\SkiaSharp\GRRecordingContext $context, \SkiaSharp\GRBackendTexture $texture, \SkiaSharp\GRSurfaceOrigin $origin, \SkiaSharp\SKColorType $colorType, \SkiaSharp\SKAlphaType $alpha, \SkiaSharp\SKColorSpace $colorspace, \SkiaSharp\SKImageTextureReleaseDelegate $releaseProc)
     * @method \SkiaSharp\SKImage FromTexture(\SkiaSharp\GRRecordingContext $context, \SkiaSharp\GRBackendTexture $texture, \SkiaSharp\GRSurfaceOrigin $origin, \SkiaSharp\SKColorType $colorType, \SkiaSharp\SKAlphaType $alpha, \SkiaSharp\SKColorSpace $colorspace, \SkiaSharp\SKImageTextureReleaseDelegate $releaseProc, \System\Object $releaseContext)
     * @method \SkiaSharp\SKImage FromAdoptedTexture(\SkiaSharp\GRContext $context, \SkiaSharp\GRBackendTextureDesc $desc, \SkiaSharp\SKAlphaType $alpha)
     * @method \SkiaSharp\SKImage FromAdoptedTexture(\SkiaSharp\GRContext $context, \SkiaSharp\GRGlBackendTextureDesc $desc)
     * @method \SkiaSharp\SKImage FromAdoptedTexture(\SkiaSharp\GRContext $context, \SkiaSharp\GRGlBackendTextureDesc $desc, \SkiaSharp\SKAlphaType $alpha)
     * @method \SkiaSharp\SKImage FromAdoptedTexture(\SkiaSharp\GRContext $context, \SkiaSharp\GRBackendTexture $texture, \SkiaSharp\SKColorType $colorType)
     * @method \SkiaSharp\SKImage FromAdoptedTexture(\SkiaSharp\GRContext $context, \SkiaSharp\GRBackendTexture $texture, \SkiaSharp\GRSurfaceOrigin $origin, \SkiaSharp\SKColorType $colorType)
     * @method \SkiaSharp\SKImage FromAdoptedTexture(\SkiaSharp\GRContext $context, \SkiaSharp\GRBackendTexture $texture, \SkiaSharp\GRSurfaceOrigin $origin, \SkiaSharp\SKColorType $colorType, \SkiaSharp\SKAlphaType $alpha)
     * @method \SkiaSharp\SKImage FromAdoptedTexture(\SkiaSharp\GRContext $context, \SkiaSharp\GRBackendTexture $texture, \SkiaSharp\GRSurfaceOrigin $origin, \SkiaSharp\SKColorType $colorType, \SkiaSharp\SKAlphaType $alpha, \SkiaSharp\SKColorSpace $colorspace)
     * @method \SkiaSharp\SKImage FromAdoptedTexture(\SkiaSharp\GRRecordingContext $context, \SkiaSharp\GRBackendTexture $texture, \SkiaSharp\SKColorType $colorType)
     * @method \SkiaSharp\SKImage FromAdoptedTexture(\SkiaSharp\GRRecordingContext $context, \SkiaSharp\GRBackendTexture $texture, \SkiaSharp\GRSurfaceOrigin $origin, \SkiaSharp\SKColorType $colorType)
     * @method \SkiaSharp\SKImage FromAdoptedTexture(\SkiaSharp\GRRecordingContext $context, \SkiaSharp\GRBackendTexture $texture, \SkiaSharp\GRSurfaceOrigin $origin, \SkiaSharp\SKColorType $colorType, \SkiaSharp\SKAlphaType $alpha)
     * @method \SkiaSharp\SKImage FromAdoptedTexture(\SkiaSharp\GRRecordingContext $context, \SkiaSharp\GRBackendTexture $texture, \SkiaSharp\GRSurfaceOrigin $origin, \SkiaSharp\SKColorType $colorType, \SkiaSharp\SKAlphaType $alpha, \SkiaSharp\SKColorSpace $colorspace)
     * @method \SkiaSharp\SKImage FromPicture(\SkiaSharp\SKPicture $picture, \SkiaSharp\SKSizeI $dimensions, \SkiaSharp\SKMatrix $matrix)
     * @method \SkiaSharp\SKImage FromPicture(\SkiaSharp\SKPicture $picture, \SkiaSharp\SKSizeI $dimensions, \SkiaSharp\SKPaint $paint)
     * @method \SkiaSharp\SKImage FromPicture(\SkiaSharp\SKPicture $picture, \SkiaSharp\SKSizeI $dimensions, \SkiaSharp\SKMatrix $matrix, \SkiaSharp\SKPaint $paint)
     * @method \SkiaSharp\SKData Encode(\SkiaSharp\SKPixelSerializer $serializer)
     * @method \SkiaSharp\SKData Encode(\SkiaSharp\SKEncodedImageFormat $format, int $quality)
     * @method \SkiaSharp\SKShader ToShader(\SkiaSharp\SKShaderTileMode $tileX, \SkiaSharp\SKShaderTileMode $tileY)
     * @method \SkiaSharp\SKShader ToShader(\SkiaSharp\SKShaderTileMode $tileX, \SkiaSharp\SKShaderTileMode $tileY, \SkiaSharp\SKMatrix $localMatrix)
     * @method bool PeekPixels(\SkiaSharp\SKPixmap $pixmap)
     * @method bool IsValid(\SkiaSharp\GRRecordingContext $context)
     * @method bool ReadPixels(\SkiaSharp\SKImageInfo $dstInfo, \System\IntPtr $dstPixels)
     * @method bool ReadPixels(\SkiaSharp\SKImageInfo $dstInfo, \System\IntPtr $dstPixels, int $dstRowBytes)
     * @method bool ReadPixels(\SkiaSharp\SKImageInfo $dstInfo, \System\IntPtr $dstPixels, int $dstRowBytes, int $srcX, int $srcY)
     * @method bool ReadPixels(\SkiaSharp\SKImageInfo $dstInfo, \System\IntPtr $dstPixels, int $dstRowBytes, int $srcX, int $srcY, \SkiaSharp\SKImageCachingHint $cachingHint)
     * @method bool ReadPixels(\SkiaSharp\SKPixmap $pixmap, int $srcX, int $srcY)
     * @method bool ReadPixels(\SkiaSharp\SKPixmap $pixmap, int $srcX, int $srcY, \SkiaSharp\SKImageCachingHint $cachingHint)
     * @method bool ScalePixels(\SkiaSharp\SKPixmap $dst, \SkiaSharp\SKFilterQuality $quality, \SkiaSharp\SKImageCachingHint $cachingHint)
     * @method \SkiaSharp\SKImage ToRasterImage(bool $ensurePixelData)
     * @method \SkiaSharp\SKImage ToTextureImage(\SkiaSharp\GRContext $context, \SkiaSharp\SKColorSpace $colorspace)
     * @method \SkiaSharp\SKImage ToTextureImage(\SkiaSharp\GRContext $context, bool $mipmapped)
     */
    /**
     * Creates a new raster-based  using the specified information.
     * @param \SkiaSharp\SKImageInfo $info The image information to use.
     * @return \SkiaSharp\SKImage Returns the new  instance.
     */
    public static function Create($info) {}

    /**
     * Creates a new image from a copy of an in-memory buffer.
     * @param \SkiaSharp\SKPixmap $pixmap The pixmap that contains the image information and buffer location.
     * @return \SkiaSharp\SKImage A new image with a copy of the contents of the specified buffer, or  on error.
     */
    public static function FromPixelCopy($pixmap) {}

    /**
     * Creates a new image from an in-memory buffer.
     * @param \SkiaSharp\SKImageInfo $info The image information describing the encoding of the image in memory.
     * @param \SkiaSharp\SKData $data The data object that contains the pixel data.
     * @param int $rowBytes The specified the number of bytes used per row in the image.
     * @return \SkiaSharp\SKImage A new image wrapping the specified buffer, or  on error.
     */
    public static function FromPixelData($info, $data, $rowBytes) {}

    /**
     * Creates a new image from an in-memory buffer.
     * @param \SkiaSharp\SKPixmap $pixmap The pixmap that contains the image information and buffer location.
     * @return \SkiaSharp\SKImage A new image wrapping the specified buffer, or  on error.
     */
    public static function FromPixels($pixmap) {}

    /**
     * Creates a new image from an encoded image wrapped by the data.
     * @param \SkiaSharp\SKData $data The data holding the encoded image.
     * @return \SkiaSharp\SKImage The decoded image, or  on error.
     */
    public static function FromEncodedData($data) {}

    /**
     * Creates a new image from the provided .
     * @param \SkiaSharp\SKBitmap $bitmap The bitmap that will be used as the source for the image.
     * @return \SkiaSharp\SKImage An image whose contents are the contents of the specified bitmap.
     */
    public static function FromBitmap($bitmap) {}

    /**
     * Creates a new image from the specified texture descriptor.
     * @param \SkiaSharp\GRContext $context The graphics context.
     * @param \SkiaSharp\GRBackendTextureDesc $desc The description of the existing texture.
     * @return \SkiaSharp\SKImage Returns the new image, or  if the specified descriptor is unsupported.
     */
    public static function FromTexture($context, $desc) {}

    /**
     * Creates a new image from the specified texture descriptor.
     * @param \SkiaSharp\GRContext $context The graphics context.
     * @param \SkiaSharp\GRBackendTextureDesc $desc The description of the existing texture.
     * @return \SkiaSharp\SKImage Returns the new image, or  if the specified descriptor is unsupported.
     */
    public static function FromAdoptedTexture($context, $desc) {}

    /**
     * Creates a new image from the provided .
     * @param \SkiaSharp\SKPicture $picture The picture.
     * @param \SkiaSharp\SKSizeI $dimensions The size of the raster image.
     * @return \SkiaSharp\SKImage An image whose contents is the picture.
     */
    public static function FromPicture($picture, $dimensions) {}

    /**
     * Encodes the image using the  format.
     * @return \SkiaSharp\SKData Returns the  wrapping the encoded image.
     */
    public function Encode() {}

    /**
     * To be added.
     * @return \SkiaSharp\SKShader To be added.
     */
    public function ToShader() {}

    /**
     * Returns the pixmap if the image is raster-based.
     * @return \SkiaSharp\SKPixmap Returns the pixmap, or  if the image does not have access to pixel data.
     */
    public function PeekPixels() {}

    /**
     * To be added.
     * @param \SkiaSharp\GRContext $context To be added.
     * @return bool To be added.
     */
    public function IsValid($context) {}

    /**
     * To be added.
     * @param \SkiaSharp\SKPixmap $pixmap To be added.
     * @return bool To be added.
     */
    public function ReadPixels($pixmap) {}

    /**
     * Copies the pixels from this image into the destination pixmap, scaling the image if the dimensions differ.
     * @param \SkiaSharp\SKPixmap $dst The pixmap describing the destination pixel buffer.
     * @param \SkiaSharp\SKFilterQuality $quality The quality of scaling to use.
     * @return bool Returns  on success, or  if the color type/alpha type could not be converted to the destination types.
     */
    public function ScalePixels($dst, $quality) {}

    /**
     * Returns a new image that is a subset of this image.
     * @param \SkiaSharp\SKRectI $subset The rectangle indicating the subset to obtain.
     * @return \SkiaSharp\SKImage Returns the new image, or  if there was an error or the rectangle does not intersect the image.
     */
    public function Subset($subset) {}

    /**
     * Returns a raster-based image of the current image.
     * @return \SkiaSharp\SKImage Returns a raster-based copy of a texture image, or the same image if it already raster-based.
     */
    public function ToRasterImage() {}

    /**
     * To be added.
     * @param \SkiaSharp\GRContext $context To be added.
     * @return \SkiaSharp\SKImage To be added.
     */
    public function ToTextureImage($context) {}

    /**
     * @return \System\IntPtr
     */
    public function get_Handle() {}

}
