<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\PixelFormats;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.PixelFormats.A8
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Packed pixel type containing a single 8-bit normalized alpha value.  Ranges from [0, 0, 0, 0] to [0, 0, 0, 1] in vector form.
 */
class A8 extends \System\ValueType
{
    /**
     * @var int
     */
    public $PackedValue;

    /**
     * @method bool Equals(\SixLabors\ImageSharp\PixelFormats\A8 $other)
     */
    /**
     * @param \System\Numerics\Vector4 $vector
     * @return void
     */
    public function FromScaledVector4($vector) {}

    /**
     * @return \System\Numerics\Vector4
     */
    public function ToScaledVector4() {}

    /**
     * @param \System\Numerics\Vector4 $vector
     * @return void
     */
    public function FromVector4($vector) {}

    /**
     * @return \System\Numerics\Vector4
     */
    public function ToVector4() {}

    /**
     * @param \SixLabors\ImageSharp\PixelFormats\Argb32 $source
     * @return void
     */
    public function FromArgb32($source) {}

    /**
     * @param \SixLabors\ImageSharp\PixelFormats\Bgr24 $source
     * @return void
     */
    public function FromBgr24($source) {}

    /**
     * @param \SixLabors\ImageSharp\PixelFormats\Bgra32 $source
     * @return void
     */
    public function FromBgra32($source) {}

    /**
     * @param \SixLabors\ImageSharp\PixelFormats\Bgra5551 $source
     * @return void
     */
    public function FromBgra5551($source) {}

    /**
     * @param \SixLabors\ImageSharp\PixelFormats\L8 $source
     * @return void
     */
    public function FromL8($source) {}

    /**
     * @param \SixLabors\ImageSharp\PixelFormats\L16 $source
     * @return void
     */
    public function FromL16($source) {}

    /**
     * @param \SixLabors\ImageSharp\PixelFormats\La16 $source
     * @return void
     */
    public function FromLa16($source) {}

    /**
     * @param \SixLabors\ImageSharp\PixelFormats\La32 $source
     * @return void
     */
    public function FromLa32($source) {}

    /**
     * @param \SixLabors\ImageSharp\PixelFormats\Rgb24 $source
     * @return void
     */
    public function FromRgb24($source) {}

    /**
     * @param \SixLabors\ImageSharp\PixelFormats\Rgba32 $source
     * @return void
     */
    public function FromRgba32($source) {}

    /**
     * @param \SixLabors\ImageSharp\PixelFormats\Rgb48 $source
     * @return void
     */
    public function FromRgb48($source) {}

    /**
     * @param \SixLabors\ImageSharp\PixelFormats\Rgba64 $source
     * @return void
     */
    public function FromRgba64($source) {}

    /**
     * Compares an object with the packed vector.
     * @param \System\Object $obj The object to compare.
     * @return bool True if the object is equal to the packed vector.
     */
    public function Equals($obj) {}

    /**
     * Gets a string representation of the packed vector.
     * @return string A string representation of the packed vector.
     */
    public function ToString() {}

    /**
     * @return int
     */
    public function GetHashCode() {}

}
