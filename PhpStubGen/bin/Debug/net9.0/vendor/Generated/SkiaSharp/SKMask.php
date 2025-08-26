<?php
declare(strict_types=1);

namespace SkiaSharp;

/**
 * Stub generated from .NET type SkiaSharp.SKMask
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A mask is used to describe alpha bitmaps, either 1-bit, 8-bit, or the 3-channel 3D format.
 */
class SKMask extends \System\ValueType
{
    /**
     * @var \System\IntPtr
     * Get the pointer to the mask's image data location.
     */
    public $Image;

    /**
     * @var \SkiaSharp\SKRectI
     * Gets the bounds of the mask in the image.
     */
    public $Bounds;

    /**
     * @var int
     * Gets the number of bytes per row.
     */
    public $RowBytes;

    /**
     * @var \SkiaSharp\SKMaskFormat
     * Gets the format of the mask image.
     */
    public $Format;

    /**
     * @var bool
     * Gets a value indicating whether the mask's bounds are empty.
     */
    public $IsEmpty;

    /**
     * @method bool Equals(\System\Object $obj)
     * @method \System\IntPtr AllocateImage(int $size)
     * @method void FreeImage(\System\IntPtr $image)
     */
    /**
     * To be added.
     * @param \SkiaSharp\SKMask $obj To be added.
     * @return bool To be added.
     */
    public function Equals($obj) {}

    /**
     * To be added.
     * @return int To be added.
     */
    public function GetHashCode() {}

    /**
     * Allocates a memory block for the mask's image.
     * @return int Returns the total size of the allocated memory.
     */
    public function AllocateImage() {}

    /**
     * De-allocate the mask's image data.
     * @return void
     */
    public function FreeImage() {}

    /**
     * Calculates the byte size of the mask, assuming only 1 plane.
     * @return int Returns the byte size of the mask.
     */
    public function ComputeImageSize() {}

    /**
     * Calculates the byte size of the mask, taking into account any extra planes (e.g. ).
     * @return int Returns the byte size of the mask.
     */
    public function ComputeTotalImageSize() {}

    /**
     * Returns the bit value of the specified specified pixel.
     * @param int $x The x-coordinate, which must be contained by the mask's bounds.
     * @param int $y The y-coordinate, which must be contained by the mask's bounds.
     * @return int Returns the bit value of the specified specified pixel.
     */
    public function GetAddr1($x, $y) {}

    /**
     * Returns the 8-bit value of the specified specified pixel.
     * @param int $x The x-coordinate, which must be contained by the mask's bounds.
     * @param int $y The y-coordinate, which must be contained by the mask's bounds.
     * @return int Returns the 8-bit value of the specified specified pixel.
     */
    public function GetAddr8($x, $y) {}

    /**
     * Returns the 16-bit value of the specified specified pixel.
     * @param int $x The x-coordinate, which must be contained by the mask's bounds.
     * @param int $y The y-coordinate, which must be contained by the mask's bounds.
     * @return int Returns the 16-bit value of the specified specified pixel.
     */
    public function GetAddr16($x, $y) {}

    /**
     * Returns the 32-bit value of the specified specified pixel.
     * @param int $x The x-coordinate, which must be contained by the mask's bounds.
     * @param int $y The y-coordinate, which must be contained by the mask's bounds.
     * @return int Returns the 32-bit value of the specified specified pixel.
     */
    public function GetAddr32($x, $y) {}

    /**
     * Returns the address of the specified pixel, computing the pixel-size at runtime based on the mask format.
     * @param int $x The x-coordinate, which must be contained by the mask's bounds.
     * @param int $y The y-coordinate, which must be contained by the mask's bounds.
     * @return \System\IntPtr Returns the address of the specified pixel.
     */
    public function GetAddr($x, $y) {}

    /**
     * Creates an instance of  with the specified configuration, and copies the image data.
     * @param array $image The image data to copy into the mask.
     * @param \SkiaSharp\SKRectI $bounds The bounds of the mask in the image.
     * @param int $rowBytes The number of bytes per row.
     * @param \SkiaSharp\SKMaskFormat $format The format of the mask image.
     * @return \SkiaSharp\SKMask Returns the instance of the mask.
     */
    public static function Create($image, $bounds, $rowBytes, $format) {}

}
