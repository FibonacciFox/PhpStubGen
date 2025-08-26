<?php
declare(strict_types=1);

namespace SkiaSharp;

/**
 * Stub generated from .NET type SkiaSharp.SKColor
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * 32-bit ARGB unpremultiplied color value.
 */
class SKColor extends \System\ValueType
{
    /**
     * @var int
     * Gets the alpha component of the color.
     */
    public $Alpha;

    /**
     * @var int
     * Gets the red component of the color.
     */
    public $Red;

    /**
     * @var int
     * Gets the green component of the color.
     */
    public $Green;

    /**
     * @var int
     * Gets the blue component of the color.
     */
    public $Blue;

    /**
     * @var float
     * Gets the hue value.
     */
    public $Hue;

    /**
     * @method bool Equals(\System\Object $other)
     */
    /**
     * Returns a new color based on this current instance, but with the new red channel value.
     * @param int $red The new red component.
     * @return \SkiaSharp\SKColor
     */
    public function WithRed($red) {}

    /**
     * Returns a new color based on this current instance, but with the new green channel value.
     * @param int $green The new green component.
     * @return \SkiaSharp\SKColor
     */
    public function WithGreen($green) {}

    /**
     * Returns a new color based on this current instance, but with the new blue channel value.
     * @param int $blue The new blue component.
     * @return \SkiaSharp\SKColor
     */
    public function WithBlue($blue) {}

    /**
     * Returns a new color based on this current instance, but with the new alpha channel value.
     * @param int $alpha The new alpha component.
     * @return \SkiaSharp\SKColor
     */
    public function WithAlpha($alpha) {}

    /**
     * Creates a color from the specified hue, saturation, lightness/luminosity and alpha values.
     * @param float $h The hue value.
     * @param float $s The saturation value.
     * @param float $l The lightness/luminosity value.
     * @param int $a The alpha value.
     * @return \SkiaSharp\SKColor The new  instance.
     */
    public static function FromHsl($h, $s, $l, $a = null) {}

    /**
     * Creates a color from the specified hue, saturation, value/brightness and alpha values.
     * @param float $h The hue value.
     * @param float $s The saturation value.
     * @param float $v The value/brightness value.
     * @param int $a The alpha value.
     * @return \SkiaSharp\SKColor The new  instance.
     */
    public static function FromHsv($h, $s, $v, $a = null) {}

    /**
     * Returns the color as a string in the format: #AARRGGBB.
     * @return string
     */
    public function ToString() {}

    /**
     * Determines whether the specified object is equal to the current object.
     * @param \SkiaSharp\SKColor $obj The color to compare with the current color.
     * @return bool Returns  if the specified object is equal to the current object; otherwise, .
     */
    public function Equals($obj) {}

    /**
     * Serves as the default hash function.
     * @return int Returns a hash code for the current object.
     */
    public function GetHashCode() {}

    /**
     * Converts the hexadecimal string representation of a color to its  equivalent.
     * @param string $hexString The hexadecimal string representation of a color.
     * @return \SkiaSharp\SKColor The new  instance.
     */
    public static function Parse($hexString) {}

}
