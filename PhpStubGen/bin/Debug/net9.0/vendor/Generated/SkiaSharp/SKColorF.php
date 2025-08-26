<?php
declare(strict_types=1);

namespace SkiaSharp;

/**
 * Stub generated from .NET type SkiaSharp.SKColorF
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * 16-bit, floating-point, ARGB unpremultiplied color value.
 */
class SKColorF extends \System\ValueType
{
    /**
     * @var float
     * Gets the hue value.
     */
    public $Hue;

    /**
     * @var float
     * Gets the red component of the color.
     */
    public $Red;

    /**
     * @var float
     * Gets the green component of the color.
     */
    public $Green;

    /**
     * @var float
     * Gets the blue component of the color.
     */
    public $Blue;

    /**
     * @var float
     * Gets the alpha component of the color.
     */
    public $Alpha;

    /**
     * @method bool Equals(\System\Object $obj)
     */
    /**
     * Returns a new color based on this current instance, but with the new red channel value.
     * @param float $red The new red component.
     * @return \SkiaSharp\SKColorF
     */
    public function WithRed($red) {}

    /**
     * Returns a new color based on this current instance, but with the new green channel value.
     * @param float $green The new green component.
     * @return \SkiaSharp\SKColorF
     */
    public function WithGreen($green) {}

    /**
     * Returns a new color based on this current instance, but with the new blue channel value.
     * @param float $blue The new blue component.
     * @return \SkiaSharp\SKColorF
     */
    public function WithBlue($blue) {}

    /**
     * Returns a new color based on this current instance, but with the new alpha channel value.
     * @param float $alpha The new alpha component.
     * @return \SkiaSharp\SKColorF
     */
    public function WithAlpha($alpha) {}

    /**
     * Clamp the color components in the range [0..1].
     * @return \SkiaSharp\SKColorF Returns the clamped color.
     */
    public function Clamp() {}

    /**
     * Creates a color from the specified hue, saturation, lightness/luminosity and alpha values.
     * @param float $h The hue value.
     * @param float $s The saturation value.
     * @param float $l The lightness/luminosity value.
     * @param float $a The alpha value.
     * @return \SkiaSharp\SKColorF The new  instance.
     */
    public static function FromHsl($h, $s, $l, $a = null) {}

    /**
     * Creates a color from the specified hue, saturation, value/brightness and alpha values.
     * @param float $h The hue value.
     * @param float $s The saturation value.
     * @param float $v The value/brightness value.
     * @param float $a The alpha value.
     * @return \SkiaSharp\SKColorF The new  instance.
     */
    public static function FromHsv($h, $s, $v, $a = null) {}

    /**
     * Returns the color as a string in the format: #AARRGGBB.
     * @return string
     */
    public function ToString() {}

    /**
     * Determines whether the specified object is equal to the current object.
     * @param \SkiaSharp\SKColorF $obj The color to compare with the current color.
     * @return bool Returns  if the specified object is equal to the current object; otherwise, .
     */
    public function Equals($obj) {}

    /**
     * Serves as the default hash function.
     * @return int Returns a hash code for the current object.
     */
    public function GetHashCode() {}

}
