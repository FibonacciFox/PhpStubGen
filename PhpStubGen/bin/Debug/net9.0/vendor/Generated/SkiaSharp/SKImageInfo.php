<?php
declare(strict_types=1);

namespace SkiaSharp;

/**
 * Stub generated from .NET type SkiaSharp.SKImageInfo
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Describe an image's dimensions and pixel type.
 */
class SKImageInfo extends \System\ValueType
{
    /**
     * @var int
     * Gets or sets the width.
     */
    public $Width;

    /**
     * @var int
     * Gets or sets the height.
     */
    public $Height;

    /**
     * @var \SkiaSharp\SKColorType
     * Gets or sets the color type.
     */
    public $ColorType;

    /**
     * @var \SkiaSharp\SKAlphaType
     * Gets the transparency type for the image info.
     */
    public $AlphaType;

    /**
     * @var \SkiaSharp\SKColorSpace
     * Gets or sets the color space.
     */
    public $ColorSpace;

    /**
     * @var int
     * Gets the number of bytes used per pixel.
     */
    public $BytesPerPixel;

    /**
     * @var int
     * Gets the number of bits used per pixel.
     */
    public $BitsPerPixel;

    /**
     * @var int
     * Gets the total number of bytes needed to store the bitmap data.
     */
    public $BytesSize;

    /**
     * @var int
     * Gets the total number of bytes needed to store the bitmap data as a 64-bit integer.
     */
    public $BytesSize64;

    /**
     * @var int
     * Gets the number of bytes per row.
     */
    public $RowBytes;

    /**
     * @var int
     * Gets the number of bytes per row as a 64-bit integer.
     */
    public $RowBytes64;

    /**
     * @var bool
     * Gets a value indicating whether the width or height are less or equal than zero.
     */
    public $IsEmpty;

    /**
     * @var bool
     * Gets a value indicating whether the configured alpha type is opaque.
     */
    public $IsOpaque;

    /**
     * @var \SkiaSharp\SKSizeI
     * Gets the current size of the image.
     */
    public $Size;

    /**
     * @var \SkiaSharp\SKRectI
     * Gets a rectangle with the current width and height.
     */
    public $Rect;

    /**
     * @method \SkiaSharp\SKImageInfo WithSize(int $width, int $height)
     * @method bool Equals(\System\Object $obj)
     */
    /**
     * To be added.
     * @param \SkiaSharp\SKSizeI $size To be added.
     * @return \SkiaSharp\SKImageInfo To be added.
     */
    public function WithSize($size) {}

    /**
     * Creates a new  with the same properties as this , but with the specified color type.
     * @param \SkiaSharp\SKColorType $newColorType The color type.
     * @return \SkiaSharp\SKImageInfo Returns the new .
     */
    public function WithColorType($newColorType) {}

    /**
     * Creates a new  with the same properties as this , but with the specified color space.
     * @param \SkiaSharp\SKColorSpace $newColorSpace The color space.
     * @return \SkiaSharp\SKImageInfo Returns the new .
     */
    public function WithColorSpace($newColorSpace) {}

    /**
     * Creates a new  with the same properties as this , but with the specified transparency type.
     * @param \SkiaSharp\SKAlphaType $newAlphaType The alpha/transparency type.
     * @return \SkiaSharp\SKImageInfo Returns the new .
     */
    public function WithAlphaType($newAlphaType) {}

    /**
     * To be added.
     * @param \SkiaSharp\SKImageInfo $obj To be added.
     * @return bool To be added.
     */
    public function Equals($obj) {}

    /**
     * To be added.
     * @return int To be added.
     */
    public function GetHashCode() {}

}
