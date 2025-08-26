<?php
declare(strict_types=1);

namespace System\Drawing;

/**
 * Stub generated from .NET type System.Drawing.Bitmap
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class Bitmap extends \System\Drawing\Image
{
    /**
     * @method \System\Drawing\Bitmap Clone(\System\Drawing\RectangleF $rect, \System\Drawing\Imaging\PixelFormat $format)
     * @method \System\IntPtr GetHbitmap(\System\Drawing\Color $background)
     * @method \System\Drawing\Imaging\BitmapData LockBits(\System\Drawing\Rectangle $rect, \System\Drawing\Imaging\ImageLockMode $flags, \System\Drawing\Imaging\PixelFormat $format, \System\Drawing\Imaging\BitmapData $bitmapData)
     * @method void MakeTransparent(\System\Drawing\Color $transparentColor)
     */
    /**
     * @param \System\Drawing\Rectangle $rect
     * @param \System\Drawing\Imaging\PixelFormat $format
     * @return \System\Drawing\Bitmap
     */
    public function Clone($rect, $format) {}

    /**
     * @param \System\IntPtr $hicon
     * @return \System\Drawing\Bitmap
     */
    public static function FromHicon($hicon) {}

    /**
     * @param \System\IntPtr $hinstance
     * @param string $bitmapName
     * @return \System\Drawing\Bitmap
     */
    public static function FromResource($hinstance, $bitmapName) {}

    /**
     * @return \System\IntPtr
     */
    public function GetHbitmap() {}

    /**
     * @return \System\IntPtr
     */
    public function GetHicon() {}

    /**
     * @param int $x
     * @param int $y
     * @return \System\Drawing\Color
     */
    public function GetPixel($x, $y) {}

    /**
     * @param \System\Drawing\Rectangle $rect
     * @param \System\Drawing\Imaging\ImageLockMode $flags
     * @param \System\Drawing\Imaging\PixelFormat $format
     * @return \System\Drawing\Imaging\BitmapData
     */
    public function LockBits($rect, $flags, $format) {}

    /**
     * @return void
     */
    public function MakeTransparent() {}

    /**
     * @param int $x
     * @param int $y
     * @param \System\Drawing\Color $color
     * @return void
     */
    public function SetPixel($x, $y, $color) {}

    /**
     * @param float $xDpi
     * @param float $yDpi
     * @return void
     */
    public function SetResolution($xDpi, $yDpi) {}

    /**
     * @param \System\Drawing\Imaging\BitmapData $bitmapdata
     * @return void
     */
    public function UnlockBits($bitmapdata) {}

}
