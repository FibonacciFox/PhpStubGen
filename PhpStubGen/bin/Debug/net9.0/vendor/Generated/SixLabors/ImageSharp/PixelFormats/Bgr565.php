<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\PixelFormats;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.PixelFormats.Bgr565
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Packed pixel type containing unsigned normalized values ranging from 0 to 1. The x and z components use 5 bits, and the y component uses 6 bits.  Ranges from [0, 0, 0, 1] to [1, 1, 1, 1] in vector form.
 */
class Bgr565 extends \System\ValueType
{
    /**
     * @var int
     */
    public $PackedValue;

    /**
     * @method bool Equals(\SixLabors\ImageSharp\PixelFormats\Bgr565 $other)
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
     * @param \SixLabors\ImageSharp\PixelFormats\Bgra5551 $source
     * @return void
     */
    public function FromBgra5551($source) {}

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
     * Expands the packed representation into a . The vector components are typically expanded in least to greatest significance order.
     * @return \System\Numerics\Vector3 The .
     */
    public function ToVector3() {}

    /**
     * @param \System\Object $obj
     * @return bool
     */
    public function Equals($obj) {}

    /**
     * @return string
     */
    public function ToString() {}

    /**
     * @return int
     */
    public function GetHashCode() {}

}
