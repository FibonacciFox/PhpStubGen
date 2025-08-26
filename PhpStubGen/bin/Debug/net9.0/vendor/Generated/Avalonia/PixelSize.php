<?php
declare(strict_types=1);

namespace Avalonia;

/**
 * Stub generated from .NET type Avalonia.PixelSize
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a size in device pixels.
 */
class PixelSize extends \System\ValueType
{
    /**
     * @var float
     * Gets the aspect ratio of the size.
     */
    public $AspectRatio;

    /**
     * @var int
     * Gets the width.
     */
    public $Width;

    /**
     * @var int
     * Gets the height.
     */
    public $Height;

    /**
     * @method bool Equals(\System\Object $obj)
     * @method \Avalonia\Size ToSize(\Avalonia\Vector $scale)
     * @method \Avalonia\Size ToSizeWithDpi(\Avalonia\Vector $dpi)
     * @method \Avalonia\PixelSize FromSize(\Avalonia\Size $size, \Avalonia\Vector $scale)
     * @method \Avalonia\PixelSize FromSizeWithDpi(\Avalonia\Size $size, \Avalonia\Vector $dpi)
     */
    /**
     * Parses a  string.
     * @param string $s The string.
     * @return \Avalonia\PixelSize The .
     */
    public static function Parse($s) {}

    /**
     * Returns a boolean indicating whether the size is equal to the other given size.
     * @param \Avalonia\PixelSize $other The other size to test equality against.
     * @return bool True if this size is equal to other; False otherwise.
     */
    public function Equals($other) {}

    /**
     * Returns a hash code for a .
     * @return int The hash code.
     */
    public function GetHashCode() {}

    /**
     * Returns a new  with the same height and the specified width.
     * @param int $width The width.
     * @return \Avalonia\PixelSize The new .
     */
    public function WithWidth($width) {}

    /**
     * Returns a new  with the same width and the specified height.
     * @param int $height The height.
     * @return \Avalonia\PixelSize The new .
     */
    public function WithHeight($height) {}

    /**
     * Converts the  to a device-independent  using the specified scaling factor.
     * @param float $scale The scaling factor.
     * @return \Avalonia\Size The device-independent size.
     */
    public function ToSize($scale) {}

    /**
     * Converts the  to a device-independent  using the specified dots per inch (DPI).
     * @param float $dpi The dots per inch.
     * @return \Avalonia\Size The device-independent size.
     */
    public function ToSizeWithDpi($dpi) {}

    /**
     * Converts a  to device pixels using the specified scaling factor.
     * @param \Avalonia\Size $size The size.
     * @param float $scale The scaling factor.
     * @return \Avalonia\PixelSize The device-independent size.
     */
    public static function FromSize($size, $scale) {}

    /**
     * Converts a  to device pixels using the specified dots per inch (DPI).
     * @param \Avalonia\Size $size The size.
     * @param float $dpi The dots per inch.
     * @return \Avalonia\PixelSize The device-independent size.
     */
    public static function FromSizeWithDpi($size, $dpi) {}

    /**
     * Returns the string representation of the size.
     * @return string The string representation of the size.
     */
    public function ToString() {}

}
