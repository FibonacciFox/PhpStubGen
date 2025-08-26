<?php
declare(strict_types=1);

namespace Avalonia;

/**
 * Stub generated from .NET type Avalonia.PixelPoint
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a point in device pixels.
 */
class PixelPoint extends \System\ValueType
{
    /**
     * @var int
     * Gets the X co-ordinate.
     */
    public $X;

    /**
     * @var int
     * Gets the Y co-ordinate.
     */
    public $Y;

    /**
     * @method bool Equals(\System\Object $obj)
     * @method \Avalonia\Point ToPoint(\Avalonia\Vector $scale)
     * @method \Avalonia\Point ToPointWithDpi(\Avalonia\Vector $dpi)
     * @method \Avalonia\PixelPoint FromPoint(\Avalonia\Point $point, \Avalonia\Vector $scale)
     * @method \Avalonia\PixelPoint FromPointWithDpi(\Avalonia\Point $point, \Avalonia\Vector $dpi)
     */
    /**
     * Parses a  string.
     * @param string $s The string.
     * @return \Avalonia\PixelPoint The .
     */
    public static function Parse($s) {}

    /**
     * Returns a boolean indicating whether the point is equal to the other given point.
     * @param \Avalonia\PixelPoint $other The other point to test equality against.
     * @return bool True if this point is equal to other; False otherwise.
     */
    public function Equals($other) {}

    /**
     * Returns a hash code for a .
     * @return int The hash code.
     */
    public function GetHashCode() {}

    /**
     * Returns a new  with the same Y co-ordinate and the specified X co-ordinate.
     * @param int $x The X co-ordinate.
     * @return \Avalonia\PixelPoint The new .
     */
    public function WithX($x) {}

    /**
     * Returns a new  with the same X co-ordinate and the specified Y co-ordinate.
     * @param int $y The Y co-ordinate.
     * @return \Avalonia\PixelPoint The new .
     */
    public function WithY($y) {}

    /**
     * Converts the  to a device-independent  using the specified scaling factor.
     * @param float $scale The scaling factor.
     * @return \Avalonia\Point The device-independent point.
     */
    public function ToPoint($scale) {}

    /**
     * Converts the  to a device-independent  using the specified dots per inch (DPI).
     * @param float $dpi The dots per inch of the device.
     * @return \Avalonia\Point The device-independent point.
     */
    public function ToPointWithDpi($dpi) {}

    /**
     * Converts a  to device pixels using the specified scaling factor.
     * @param \Avalonia\Point $point The point.
     * @param float $scale The scaling factor.
     * @return \Avalonia\PixelPoint The device-independent point.
     */
    public static function FromPoint($point, $scale) {}

    /**
     * Converts a  to device pixels using the specified dots per inch (DPI).
     * @param \Avalonia\Point $point The point.
     * @param float $dpi The dots per inch of the device.
     * @return \Avalonia\PixelPoint The device-independent point.
     */
    public static function FromPointWithDpi($point, $dpi) {}

    /**
     * Returns the string representation of the point.
     * @return string The string representation of the point.
     */
    public function ToString() {}

}
