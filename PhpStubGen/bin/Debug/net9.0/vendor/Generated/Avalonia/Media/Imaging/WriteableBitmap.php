<?php
declare(strict_types=1);

namespace Avalonia\Media\Imaging;

/**
 * Stub generated from .NET type Avalonia.Media.Imaging.WriteableBitmap
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Holds a writeable bitmap image.
 */
class WriteableBitmap extends \Avalonia\Media\Imaging\Bitmap
{
    /**
     * @return \Avalonia\Platform\ILockedFramebuffer
     */
    public function Lock() {}

    /**
     * @param \Avalonia\PixelRect $sourceRect
     * @param \System\IntPtr $buffer
     * @param int $bufferSize
     * @param int $stride
     * @return void
     */
    public function CopyPixels($sourceRect, $buffer, $bufferSize, $stride) {}

    /**
     * @param \System\IO\Stream $stream
     * @return \Avalonia\Media\Imaging\WriteableBitmap
     */
    public static function Decode($stream) {}

    /**
     * Loads a WriteableBitmap from a stream and decodes at the desired width. Aspect ratio is maintained. This is more efficient than loading and then resizing.
     * @param \System\IO\Stream $stream The stream to read the bitmap from. This can be any supported image format.
     * @param int $width The desired width of the resulting bitmap.
     * @param \Avalonia\Media\Imaging\BitmapInterpolationMode $interpolationMode The  to use should any scaling be required.
     * @return \Avalonia\Media\Imaging\WriteableBitmap An instance of the  class.
     */
    public static function DecodeToWidth($stream, $width, $interpolationMode = null) {}

    /**
     * Loads a Bitmap from a stream and decodes at the desired height. Aspect ratio is maintained. This is more efficient than loading and then resizing.
     * @param \System\IO\Stream $stream The stream to read the bitmap from. This can be any supported image format.
     * @param int $height The desired height of the resulting bitmap.
     * @param \Avalonia\Media\Imaging\BitmapInterpolationMode $interpolationMode The  to use should any scaling be required.
     * @return \Avalonia\Media\Imaging\WriteableBitmap An instance of the  class.
     */
    public static function DecodeToHeight($stream, $height, $interpolationMode = null) {}

}
