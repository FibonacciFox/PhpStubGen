<?php
declare(strict_types=1);

namespace Avalonia\Media;

/**
 * Stub generated from .NET type Avalonia.Media.Color
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * An ARGB color.
 */
class Color extends \System\ValueType
{
    /**
     * @var int
     * Gets the Alpha component of the color.
     */
    public $A;

    /**
     * @var int
     * Gets the Red component of the color.
     */
    public $R;

    /**
     * @var int
     * Gets the Green component of the color.
     */
    public $G;

    /**
     * @var int
     * Gets the Blue component of the color.
     */
    public $B;

    /**
     * @method \Avalonia\Media\HslColor ToHsl(int $red, int $green, int $blue, int $alpha)
     * @method \Avalonia\Media\HsvColor ToHsv(int $red, int $green, int $blue, int $alpha)
     * @method bool Equals(\System\Object $obj)
     */
    /**
     * Creates a  from alpha, red, green and blue components.
     * @param int $a The alpha component.
     * @param int $r The red component.
     * @param int $g The green component.
     * @param int $b The blue component.
     * @return \Avalonia\Media\Color The color.
     */
    public static function FromArgb($a, $r, $g, $b) {}

    /**
     * Creates a  from red, green and blue components.
     * @param int $r The red component.
     * @param int $g The green component.
     * @param int $b The blue component.
     * @return \Avalonia\Media\Color The color.
     */
    public static function FromRgb($r, $g, $b) {}

    /**
     * Creates a  from an integer.
     * @param int $value The integer value.
     * @return \Avalonia\Media\Color The color.
     */
    public static function FromUInt32($value) {}

    /**
     * Parses a color string.
     * @param string $s The color string.
     * @return \Avalonia\Media\Color The .
     */
    public static function Parse($s) {}

    /**
     * Returns the string representation of the color.
     * @return string The string representation of the color.
     */
    public function ToString() {}

    /**
     * Returns the integer representation of the color.
     * @return int The integer representation of the color.
     */
    public function ToUInt32() {}

    /**
     * @return int
     */
    public function ToUint32() {}

    /**
     * Returns the HSL color model equivalent of this RGB color.
     * @return \Avalonia\Media\HslColor The HSL equivalent color.
     */
    public function ToHsl() {}

    /**
     * Returns the HSV color model equivalent of this RGB color.
     * @return \Avalonia\Media\HsvColor The HSV equivalent color.
     */
    public function ToHsv() {}

    /**
     * @param \Avalonia\Media\Color $other
     * @return bool
     */
    public function Equals($other) {}

    /**
     * @return int
     */
    public function GetHashCode() {}

}
