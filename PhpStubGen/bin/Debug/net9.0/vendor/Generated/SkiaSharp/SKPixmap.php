<?php
declare(strict_types=1);

namespace SkiaSharp;

/**
 * Stub generated from .NET type SkiaSharp.SKPixmap
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Pairs  with actual pixels and rowbytes.
 */
class SKPixmap extends \SkiaSharp\SKObject
{
    /**
     * @var \SkiaSharp\SKImageInfo
     * Gets the image info.
     */
    public $Info;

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
     * @var \SkiaSharp\SKSizeI
     * Gets the current size of the pixmap.
     */
    public $Size;

    /**
     * @var \SkiaSharp\SKRectI
     * Gets a rectangle with the current width and height.
     */
    public $Rect;

    /**
     * @var \SkiaSharp\SKColorType
     * Gets the color type.
     */
    public $ColorType;

    /**
     * @var \SkiaSharp\SKAlphaType
     * Gets the alpha type.
     */
    public $AlphaType;

    /**
     * @var \SkiaSharp\SKColorSpace
     * Gets the color space.
     */
    public $ColorSpace;

    /**
     * @var int
     * Gets the number of bytes per pixel.
     */
    public $BytesPerPixel;

    /**
     * @var int
     * Gets the number of bytes per row.
     */
    public $RowBytes;

    /**
     * @var int
     * Gets the total number of bytes needed to store the pixel data.
     */
    public $BytesSize;

    /**
     * @var \SkiaSharp\SKColorTable
     * Gets the color table.
     */
    public $ColorTable;

    /**
     * @method void Reset(\SkiaSharp\SKImageInfo $info, \System\IntPtr $addr, int $rowBytes, \SkiaSharp\SKColorTable $ctable)
     * @method void Reset(\SkiaSharp\SKImageInfo $info, \System\IntPtr $addr, int $rowBytes)
     * @method \System\IntPtr GetPixels(int $x, int $y)
     * @method bool ReadPixels(\SkiaSharp\SKImageInfo $dstInfo, \System\IntPtr $dstPixels, int $dstRowBytes, int $srcX, int $srcY, \SkiaSharp\SKTransferFunctionBehavior $behavior)
     * @method bool ReadPixels(\SkiaSharp\SKImageInfo $dstInfo, \System\IntPtr $dstPixels, int $dstRowBytes, int $srcX, int $srcY)
     * @method bool ReadPixels(\SkiaSharp\SKImageInfo $dstInfo, \System\IntPtr $dstPixels, int $dstRowBytes)
     * @method bool ReadPixels(\SkiaSharp\SKPixmap $pixmap, int $srcX, int $srcY)
     * @method \SkiaSharp\SKData Encode(\SkiaSharp\SKEncodedImageFormat $encoder, int $quality)
     * @method bool Encode(\System\IO\Stream $dst, \SkiaSharp\SKEncodedImageFormat $encoder, int $quality)
     * @method bool Encode(\SkiaSharp\SKWStream $dst, \SkiaSharp\SKEncodedImageFormat $encoder, int $quality)
     * @method bool Encode(\SkiaSharp\SKWStream $dst, \SkiaSharp\SKBitmap $src, \SkiaSharp\SKEncodedImageFormat $format, int $quality)
     * @method bool Encode(\SkiaSharp\SKWStream $dst, \SkiaSharp\SKPixmap $src, \SkiaSharp\SKEncodedImageFormat $encoder, int $quality)
     * @method bool Encode(\System\IO\Stream $dst, \SkiaSharp\SKWebpEncoderOptions $options)
     * @method bool Encode(\SkiaSharp\SKWStream $dst, \SkiaSharp\SKWebpEncoderOptions $options)
     * @method bool Encode(\SkiaSharp\SKWStream $dst, \SkiaSharp\SKPixmap $src, \SkiaSharp\SKWebpEncoderOptions $options)
     * @method \SkiaSharp\SKData Encode(\SkiaSharp\SKJpegEncoderOptions $options)
     * @method bool Encode(\System\IO\Stream $dst, \SkiaSharp\SKJpegEncoderOptions $options)
     * @method bool Encode(\SkiaSharp\SKWStream $dst, \SkiaSharp\SKJpegEncoderOptions $options)
     * @method bool Encode(\SkiaSharp\SKWStream $dst, \SkiaSharp\SKPixmap $src, \SkiaSharp\SKJpegEncoderOptions $options)
     * @method \SkiaSharp\SKData Encode(\SkiaSharp\SKPngEncoderOptions $options)
     * @method bool Encode(\System\IO\Stream $dst, \SkiaSharp\SKPngEncoderOptions $options)
     * @method bool Encode(\SkiaSharp\SKWStream $dst, \SkiaSharp\SKPngEncoderOptions $options)
     * @method bool Encode(\SkiaSharp\SKWStream $dst, \SkiaSharp\SKPixmap $src, \SkiaSharp\SKPngEncoderOptions $options)
     * @method bool ExtractSubset(\SkiaSharp\SKPixmap $result, \SkiaSharp\SKRectI $subset)
     * @method bool Erase(\SkiaSharp\SKColor $color, \SkiaSharp\SKRectI $subset)
     * @method bool Erase(\SkiaSharp\SKColorF $color)
     * @method bool Erase(\SkiaSharp\SKColorF $color, \SkiaSharp\SKRectI $subset)
     * @method bool Erase(\SkiaSharp\SKColorF $color, \SkiaSharp\SKColorSpace $colorspace, \SkiaSharp\SKRectI $subset)
     */
    /**
     * Reset the pixmap to an empty pixmap.
     * @return void
     */
    public function Reset() {}

    /**
     * Returns the memory address of the pixels.
     * @return \System\IntPtr
     */
    public function GetPixels() {}

    /**
     * Returns the color of the pixel at the specified coordinates.
     * @param int $x The column index, zero or greater, and less than the pixmap width.
     * @param int $y The row index, zero or greater, and less than the pixmap height.
     * @return \SkiaSharp\SKColor Returns the color of the pixel.
     */
    public function GetPixelColor($x, $y) {}

    /**
     * Resize the specified pixmap using the specified method.
     * @param \SkiaSharp\SKPixmap $dst The pixmap to store the resized pixels.
     * @param \SkiaSharp\SKPixmap $src The pixmap to resize.
     * @param \SkiaSharp\SKBitmapResizeMethod $method The resize method.
     * @return bool Returns  if the resize operation can be performed, otherwise .
     */
    public static function Resize($dst, $src, $method) {}

    /**
     * Copies this pixmap to the destination, scaling the pixels to fit the destination size and converting the pixels to match the color type and alpha type.
     * @param \SkiaSharp\SKPixmap $destination The pixmap to recieve the scaled and converted pixels.
     * @param \SkiaSharp\SKFilterQuality $quality The level of quality to use when scaling the pixels.
     * @return bool Returns  on success, or  if there was an error.
     */
    public function ScalePixels($destination, $quality) {}

    /**
     * Copies the pixels from the image into the specified pixmap.
     * @param \SkiaSharp\SKPixmap $pixmap The pixmap to read the pixel data into.
     * @return bool Returns  if the pixels were read, or  if there was an error.
     */
    public function ReadPixels($pixmap) {}

    /**
     * Encodes the pixmap as a WEBP.
     * @param \SkiaSharp\SKWebpEncoderOptions $options The options to use when creating the encoder.
     * @return \SkiaSharp\SKData Returns the  wrapping the encoded pixmap.
     */
    public function Encode($options) {}

    /**
     * Creates a new  which is a subset of this pixmap.
     * @param \SkiaSharp\SKRectI $subset The bounds of the pixmap subset to retrieve.
     * @return \SkiaSharp\SKPixmap Returns a subset of the pixmap.
     */
    public function ExtractSubset($subset) {}

    /**
     * Fill the entire pixmap with the specified color.
     * @param \SkiaSharp\SKColor $color The color to fill.
     * @return bool Returns  if the pixels were changed, otherwise .
     */
    public function Erase($color) {}

    /**
     * Creates a new  with the same properties as this , but with the specified color type.
     * @param \SkiaSharp\SKColorType $newColorType The color type.
     * @return \SkiaSharp\SKPixmap Returns the new .
     */
    public function WithColorType($newColorType) {}

    /**
     * Creates a new  with the same properties as this , but with the specified color space.
     * @param \SkiaSharp\SKColorSpace $newColorSpace The color space.
     * @return \SkiaSharp\SKPixmap Returns the new .
     */
    public function WithColorSpace($newColorSpace) {}

    /**
     * Creates a new  with the same properties as this , but with the specified transparency type.
     * @param \SkiaSharp\SKAlphaType $newAlphaType The alpha/transparency type.
     * @return \SkiaSharp\SKPixmap Returns the new .
     */
    public function WithAlphaType($newAlphaType) {}

}
