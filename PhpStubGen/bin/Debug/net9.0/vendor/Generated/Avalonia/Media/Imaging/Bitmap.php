<?php
declare(strict_types=1);

namespace Avalonia\Media\Imaging;

/**
 * Stub generated from .NET type Avalonia.Media.Imaging.Bitmap
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Holds a bitmap image.
 */
class Bitmap implements \Avalonia\Media\Imaging\IBitmap, \Avalonia\Media\IImageBrushSource
{
    /**
     * @var \Avalonia\Vector
     */
    public $Dpi;

    /**
     * @var \Avalonia\Size
     */
    public $Size;

    /**
     * @var \Avalonia\PixelSize
     */
    public $PixelSize;

    /**
     * @method void CopyPixels(\Avalonia\PixelRect $sourceRect, \System\IntPtr $buffer, int $bufferSize, int $stride)
     */
    /**
     * Loads a Bitmap from a stream and decodes at the desired width. Aspect ratio is maintained. This is more efficient than loading and then resizing.
     * @param \System\IO\Stream $stream The stream to read the bitmap from. This can be any supported image format.
     * @param int $width The desired width of the resulting bitmap.
     * @param \Avalonia\Media\Imaging\BitmapInterpolationMode $interpolationMode The  to use should any scaling be required.
     * @return \Avalonia\Media\Imaging\Bitmap An instance of the  class.
     */
    public static function DecodeToWidth($stream, $width, $interpolationMode = null) {}

    /**
     * Loads a Bitmap from a stream and decodes at the desired height. Aspect ratio is maintained. This is more efficient than loading and then resizing.
     * @param \System\IO\Stream $stream The stream to read the bitmap from. This can be any supported image format.
     * @param int $height The desired height of the resulting bitmap.
     * @param \Avalonia\Media\Imaging\BitmapInterpolationMode $interpolationMode The  to use should any scaling be required.
     * @return \Avalonia\Media\Imaging\Bitmap An instance of the  class.
     */
    public static function DecodeToHeight($stream, $height, $interpolationMode = null) {}

    /**
     * Creates a Bitmap scaled to a specified size from the current bitmap.
     * @param \Avalonia\PixelSize $destinationSize The destination size.
     * @param \Avalonia\Media\Imaging\BitmapInterpolationMode $interpolationMode The  to use should any scaling be required.
     * @return \Avalonia\Media\Imaging\Bitmap An instance of the  class.
     */
    public function CreateScaledBitmap($destinationSize, $interpolationMode = null) {}

    /**
     * @return void
     */
    public function Dispose() {}

    /**
     * Copies pixels to the target buffer and transcodes the pixel and alpha format if needed.
     * @param \Avalonia\Platform\ILockedFramebuffer $buffer The target buffer.
     * @param \Avalonia\Platform\AlphaFormat $alphaFormat The alpha format.
     * @return void
     */
    public function CopyPixels($buffer, $alphaFormat) {}

    /**
     * @return \Avalonia\Vector
     */
    public function get_Dpi() {}

    /**
     * @return \Avalonia\PixelSize
     */
    public function get_PixelSize() {}

}
