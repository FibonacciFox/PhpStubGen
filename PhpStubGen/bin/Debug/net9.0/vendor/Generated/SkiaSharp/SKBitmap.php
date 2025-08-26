<?php
declare(strict_types=1);

namespace SkiaSharp;

/**
 * Stub generated from .NET type SkiaSharp.SKBitmap
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The  specifies a raster bitmap.
 */
class SKBitmap extends \SkiaSharp\SKObject implements \SkiaSharp\ISKSkipObjectRegistration
{
    /**
     * @var bool
     * Gets a value indicating whether or not the bitmap is valid enough to be drawn.
     */
    public $ReadyToDraw;

    /**
     * @var \SkiaSharp\SKImageInfo
     * Gets an instance of  with all the properties of the bitmap.
     */
    public $Info;

    /**
     * @var int
     * Gets the width of the bitmap.
     */
    public $Width;

    /**
     * @var int
     * Gets the height of the bitmap.
     */
    public $Height;

    /**
     * @var \SkiaSharp\SKColorType
     * Gets the color type of the bitmap.
     */
    public $ColorType;

    /**
     * @var \SkiaSharp\SKAlphaType
     * Gets the configured  for the bitmap.
     */
    public $AlphaType;

    /**
     * @var \SkiaSharp\SKColorSpace
     * Gets the color space of the bitmap.
     */
    public $ColorSpace;

    /**
     * @var int
     * Gets the number of bytes used per pixel.
     */
    public $BytesPerPixel;

    /**
     * @var int
     * The number of bytes per row.
     */
    public $RowBytes;

    /**
     * @var int
     * Returns the byte size of the pixels, based on the  and .
     */
    public $ByteCount;

    /**
     * @var array
     * Gets a copy of all the pixel data as a byte array.
     */
    public $Bytes;

    /**
     * @var array
     * Gets all the pixels as an array of colors.
     */
    public $Pixels;

    /**
     * @var bool
     * Gets a value indicating whether the bitmap has empty dimensions.
     */
    public $IsEmpty;

    /**
     * @var bool
     * Gets a value indicating whether the bitmap has any pixelref.
     */
    public $IsNull;

    /**
     * @var bool
     * Gets a value indicating whether drawing this bitmap has any effect.
     */
    public $DrawsNothing;

    /**
     * @var bool
     * Indicates if the bitmap contents are immutable.
     */
    public $IsImmutable;

    /**
     * @var bool
     * Gets a value indicating whether the bitmap should not be cached by devices.
     */
    public $IsVolatile;

    /**
     * @var \SkiaSharp\SKColorTable
     * Gets the color table of the bitmap.
     */
    public $ColorTable;

    /**
     * @method bool TryAllocPixels(\SkiaSharp\SKImageInfo $info, int $rowBytes)
     * @method bool TryAllocPixels(\SkiaSharp\SKImageInfo $info, \SkiaSharp\SKBitmapAllocFlags $flags)
     * @method void Erase(\SkiaSharp\SKColor $color, \SkiaSharp\SKRectI $rect)
     * @method \SkiaSharp\SKBitmap Copy(\SkiaSharp\SKColorType $colorType)
     * @method bool CopyTo(\SkiaSharp\SKBitmap $destination, \SkiaSharp\SKColorType $colorType)
     * @method bool ExtractAlpha(\SkiaSharp\SKBitmap $destination, \SkiaSharp\SKPaint $paint)
     * @method void SetPixels(\System\IntPtr $pixels, \SkiaSharp\SKColorTable $ct)
     * @method \SkiaSharp\SKImageInfo DecodeBounds(\SkiaSharp\SKStream $stream)
     * @method \SkiaSharp\SKImageInfo DecodeBounds(\SkiaSharp\SKData $data)
     * @method \SkiaSharp\SKImageInfo DecodeBounds(string $filename)
     * @method \SkiaSharp\SKImageInfo DecodeBounds(array $buffer)
     * @method \SkiaSharp\SKBitmap Decode(\SkiaSharp\SKCodec $codec, \SkiaSharp\SKImageInfo $bitmapInfo)
     * @method \SkiaSharp\SKBitmap Decode(\System\IO\Stream $stream)
     * @method \SkiaSharp\SKBitmap Decode(\System\IO\Stream $stream, \SkiaSharp\SKImageInfo $bitmapInfo)
     * @method \SkiaSharp\SKBitmap Decode(\SkiaSharp\SKStream $stream)
     * @method \SkiaSharp\SKBitmap Decode(\SkiaSharp\SKStream $stream, \SkiaSharp\SKImageInfo $bitmapInfo)
     * @method \SkiaSharp\SKBitmap Decode(\SkiaSharp\SKData $data)
     * @method \SkiaSharp\SKBitmap Decode(\SkiaSharp\SKData $data, \SkiaSharp\SKImageInfo $bitmapInfo)
     * @method \SkiaSharp\SKBitmap Decode(string $filename)
     * @method \SkiaSharp\SKBitmap Decode(string $filename, \SkiaSharp\SKImageInfo $bitmapInfo)
     * @method \SkiaSharp\SKBitmap Decode(array $buffer)
     * @method \SkiaSharp\SKBitmap Decode(array $buffer, \SkiaSharp\SKImageInfo $bitmapInfo)
     * @method bool InstallPixels(\SkiaSharp\SKImageInfo $info, \System\IntPtr $pixels)
     * @method bool InstallPixels(\SkiaSharp\SKImageInfo $info, \System\IntPtr $pixels, int $rowBytes)
     * @method bool InstallPixels(\SkiaSharp\SKImageInfo $info, \System\IntPtr $pixels, int $rowBytes, \SkiaSharp\SKColorTable $ctable)
     * @method bool InstallPixels(\SkiaSharp\SKImageInfo $info, \System\IntPtr $pixels, int $rowBytes, \SkiaSharp\SKColorTable $ctable, \SkiaSharp\SKBitmapReleaseDelegate $releaseProc, \System\Object $context)
     * @method bool InstallPixels(\SkiaSharp\SKImageInfo $info, \System\IntPtr $pixels, int $rowBytes, \SkiaSharp\SKBitmapReleaseDelegate $releaseProc)
     * @method bool InstallPixels(\SkiaSharp\SKImageInfo $info, \System\IntPtr $pixels, int $rowBytes, \SkiaSharp\SKBitmapReleaseDelegate $releaseProc, \System\Object $context)
     * @method bool PeekPixels(\SkiaSharp\SKPixmap $pixmap)
     * @method bool Resize(\SkiaSharp\SKBitmap $dst, \SkiaSharp\SKBitmapResizeMethod $method)
     * @method bool Resize(\SkiaSharp\SKBitmap $dst, \SkiaSharp\SKBitmap $src, \SkiaSharp\SKBitmapResizeMethod $method)
     * @method \SkiaSharp\SKBitmap Resize(\SkiaSharp\SKImageInfo $info, \SkiaSharp\SKFilterQuality $quality)
     * @method \SkiaSharp\SKBitmap Resize(\SkiaSharp\SKSizeI $size, \SkiaSharp\SKFilterQuality $quality)
     * @method bool ScalePixels(\SkiaSharp\SKPixmap $destination, \SkiaSharp\SKFilterQuality $quality)
     * @method bool Encode(\System\IO\Stream $dst, \SkiaSharp\SKEncodedImageFormat $format, int $quality)
     * @method bool Encode(\SkiaSharp\SKWStream $dst, \SkiaSharp\SKEncodedImageFormat $format, int $quality)
     * @method \SkiaSharp\SKShader ToShader(\SkiaSharp\SKShaderTileMode $tmx, \SkiaSharp\SKShaderTileMode $tmy)
     * @method \SkiaSharp\SKShader ToShader(\SkiaSharp\SKShaderTileMode $tmx, \SkiaSharp\SKShaderTileMode $tmy, \SkiaSharp\SKMatrix $localMatrix)
     */
    /**
     * Allocates the memory for the bitmap using the specified image information.
     * @param \SkiaSharp\SKImageInfo $info The image information describing the pixels.
     * @return bool Returns true if the allocation was successful, otherwise false.
     */
    public function TryAllocPixels($info) {}

    /**
     * Reset the bitmap to its initial state.
     * @return void
     */
    public function Reset() {}

    /**
     * Marks the bitmap as immutable.
     * @return void
     */
    public function SetImmutable() {}

    /**
     * Fill the entire bitmap with the specified color.
     * @param \SkiaSharp\SKColor $color The color to fill.
     * @return void
     */
    public function Erase($color) {}

    /**
     * Returns the 8-bit value of the specified pixel.
     * @param int $x The x-coordinate of the pixel.
     * @param int $y The y-coordinate of the pixel.
     * @return int Returns the 8-bit value of the specified pixel.
     */
    public function GetAddr8($x, $y) {}

    /**
     * Returns the 16-bit value of the specified pixel.
     * @param int $x The x-coordinate of the pixel.
     * @param int $y The y-coordinate of the pixel.
     * @return int Returns the 16-bit value of the specified pixel.
     */
    public function GetAddr16($x, $y) {}

    /**
     * Returns the 32-bit value of the specified pixel.
     * @param int $x The x-coordinate of the pixel.
     * @param int $y The y-coordinate of the pixel.
     * @return int Returns the 32-bit value of the specified pixel.
     */
    public function GetAddr32($x, $y) {}

    /**
     * Returns the address of the specified pixel.
     * @param int $x The x-coordinate of the pixel.
     * @param int $y The y-coordinate of the pixel.
     * @return \System\IntPtr Returns the address of the specified pixel.
     */
    public function GetAddr($x, $y) {}

    /**
     * To be added.
     * @param int $x To be added.
     * @param int $y To be added.
     * @return \System\IntPtr To be added.
     */
    public function GetAddress($x, $y) {}

    /**
     * Returns the color corresponding to the pixel specified by the coordinates for palette-based (color table) bitmaps.
     * @param int $x The x-cordinate.
     * @param int $y The y-cordinate.
     * @return \SkiaSharp\SKPMColor Returns the color corresponding to the pixel specified by the coordinates.
     */
    public function GetIndex8Color($x, $y) {}

    /**
     * Returns the color for the pixel at the specified location.
     * @param int $x The x-cordinate.
     * @param int $y The y-cordinate.
     * @return \SkiaSharp\SKColor Alpha only color types return black with the appropriate alpha set. The value is undefined for , if the coordinates are out of bounds, if the bitmap does not have any pixels, or has not be locked with .
     */
    public function GetPixel($x, $y) {}

    /**
     * Sets the color of the pixel at a specified location.
     * @param int $x The x-coordinate.
     * @param int $y The y-coordinate.
     * @param \SkiaSharp\SKColor $color The color to set.
     * @return void
     */
    public function SetPixel($x, $y, $color) {}

    /**
     * Returns true if this bitmap's pixels can be converted into the requested color type, such that  or  could succeed.
     * @param \SkiaSharp\SKColorType $colorType The color type to check with.
     * @return bool Returns true if this bitmap's pixels can be converted into the requested color type.
     */
    public function CanCopyTo($colorType) {}

    /**
     * Copies the contents of the bitmap and returns the copy.
     * @return \SkiaSharp\SKBitmap The copy of the bitmap, or  on error.
     */
    public function Copy() {}

    /**
     * Copies the contents of the bitmap into the specified bitmap.
     * @param \SkiaSharp\SKBitmap $destination The bitmap to received the copied contents.
     * @return bool Returns true if the copy was made.
     */
    public function CopyTo($destination) {}

    /**
     * Retrieve a subset of this bitmap.
     * @param \SkiaSharp\SKBitmap $destination The bitmap that will be set to a subset of this bitmap.
     * @param \SkiaSharp\SKRectI $subset The rectangle of pixels in this bitmap that the destination will reference.
     * @return bool Returns true if the subset was retrieved, false otherwise.
     */
    public function ExtractSubset($destination, $subset) {}

    /**
     * Retrieve the alpha layer of this bitmap.
     * @param \SkiaSharp\SKBitmap $destination The bitmap to be filled with alpha layer.
     * @return bool Returns true if the alpha layer was retrieved, false otherwise.
     */
    public function ExtractAlpha($destination) {}

    /**
     * Returns the address of the pixels for this bitmap.
     * @return \System\IntPtr Returns a pointer to the region that contains the pixel data for this bitmap. This might return  if there is no pixel buffer associated with this bitmap.
     */
    public function GetPixels() {}

    /**
     * Replaces the current pixel address for the bitmap.
     * @param \System\IntPtr $pixels The new pixel address.
     * @return void
     */
    public function SetPixels($pixels) {}

    /**
     * Replaces the current color table of the bitmap.
     * @param \SkiaSharp\SKColorTable $ct The new color table.
     * @return void
     */
    public function SetColorTable($ct) {}

    /**
     * Decode the bitmap information using the specified stream.
     * @param \System\IO\Stream $stream The stream to decode.
     * @return \SkiaSharp\SKImageInfo The decoded bitmap information, or  if there was an error.
     */
    public static function DecodeBounds($stream) {}

    /**
     * Decode a bitmap using the specified codec.
     * @param \SkiaSharp\SKCodec $codec The codec to decode.
     * @return \SkiaSharp\SKBitmap The decoded bitmap, or  on error.
     */
    public static function Decode($codec) {}

    /**
     * Installs the specified pixels into the bitmap.
     * @param \SkiaSharp\SKPixmap $pixmap The pixels to install.
     * @return bool Returns true on success, or false on failure. If there was an error, the bitmap will be set to empty.
     */
    public function InstallPixels($pixmap) {}

    /**
     * Installs the specified mask's pixels into the bitmap.
     * @param \SkiaSharp\SKMask $mask The mask to install.
     * @return bool Returns true on success, or false on failure. If there was an error, the bitmap will be set to empty.
     */
    public function InstallMaskPixels($mask) {}

    /**
     * Indicates to consumers of the bitmap that the pixel data has changed.
     * @return void
     */
    public function NotifyPixelsChanged() {}

    /**
     * Returns the pixels if they are available without having to lock the bitmap.
     * @return \SkiaSharp\SKPixmap Returns the pixels if they are available, otherwise .
     */
    public function PeekPixels() {}

    /**
     * Resizes the current bitmap using the specified resize method.
     * @param \SkiaSharp\SKImageInfo $info The image information of the desired bitmap.
     * @param \SkiaSharp\SKBitmapResizeMethod $method The resize method.
     * @return \SkiaSharp\SKBitmap Returns the resized bitmap if the resize operation could be performed, otherwise .
     */
    public function Resize($info, $method) {}

    /**
     * Copies this pixmap to the destination, scaling the pixels to fit the destination size and converting the pixels to match the color type and alpha type.
     * @param \SkiaSharp\SKBitmap $destination The bitmap to recieve the scaled and converted pixels.
     * @param \SkiaSharp\SKFilterQuality $quality The level of quality to use when scaling the pixels.
     * @return bool Returns  on success, or  if there was an error.
     */
    public function ScalePixels($destination, $quality) {}

    /**
     * Creates a new bitmap from a copy of the pixel data in the specified image.
     * @param \SkiaSharp\SKImage $image The image to use to create a bitmap.
     * @return \SkiaSharp\SKBitmap Returns a new instance of , or null if the bitmap could not be created.
     */
    public static function FromImage($image) {}

    /**
     * To be added.
     * @param \SkiaSharp\SKEncodedImageFormat $format To be added.
     * @param int $quality To be added.
     * @return \SkiaSharp\SKData To be added.
     */
    public function Encode($format, $quality) {}

    /**
     * To be added.
     * @return \SkiaSharp\SKShader To be added.
     */
    public function ToShader() {}

}
