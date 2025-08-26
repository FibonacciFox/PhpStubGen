<?php
declare(strict_types=1);

namespace Avalonia;

/**
 * Stub generated from .NET type Avalonia.Size
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines a size.
 */
class Size extends \System\ValueType
{
    /**
     * @var float
     * Gets the aspect ratio of the size.
     */
    public $AspectRatio;

    /**
     * @var float
     * Gets the width.
     */
    public $Width;

    /**
     * @var float
     * Gets the height.
     */
    public $Height;

    /**
     * @method bool Equals(\System\Object $obj)
     */
    /**
     * Parses a  string.
     * @param string $s The string.
     * @return \Avalonia\Size The .
     */
    public static function Parse($s) {}

    /**
     * Constrains the size.
     * @param \Avalonia\Size $constraint The size to constrain to.
     * @return \Avalonia\Size The constrained size.
     */
    public function Constrain($constraint) {}

    /**
     * Deflates the size by a .
     * @param \Avalonia\Thickness $thickness The thickness.
     * @return \Avalonia\Size The deflated size.
     */
    public function Deflate($thickness) {}

    /**
     * Returns a boolean indicating whether the size is equal to the other given size (bitwise).
     * @param \Avalonia\Size $other The other size to test equality against.
     * @return bool True if this size is equal to other; False otherwise.
     */
    public function Equals($other) {}

    /**
     * Returns a boolean indicating whether the size is equal to the other given size (numerically).
     * @param \Avalonia\Size $other The other size to test equality against.
     * @return bool True if this size is equal to other; False otherwise.
     */
    public function NearlyEquals($other) {}

    /**
     * Returns a hash code for a .
     * @return int The hash code.
     */
    public function GetHashCode() {}

    /**
     * Inflates the size by a .
     * @param \Avalonia\Thickness $thickness The thickness.
     * @return \Avalonia\Size The inflated size.
     */
    public function Inflate($thickness) {}

    /**
     * Returns a new  with the same height and the specified width.
     * @param float $width The width.
     * @return \Avalonia\Size The new .
     */
    public function WithWidth($width) {}

    /**
     * Returns a new  with the same width and the specified height.
     * @param float $height The height.
     * @return \Avalonia\Size The new .
     */
    public function WithHeight($height) {}

    /**
     * Returns the string representation of the size.
     * @return string The string representation of the size.
     */
    public function ToString() {}

}
