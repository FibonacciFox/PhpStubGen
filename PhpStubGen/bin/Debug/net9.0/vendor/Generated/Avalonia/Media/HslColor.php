<?php
declare(strict_types=1);

namespace Avalonia\Media;

/**
 * Stub generated from .NET type Avalonia.Media.HslColor
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines a color using the hue/saturation/lightness (HSL) model. This uses a cylindrical-coordinate representation of a color.
 */
class HslColor extends \System\ValueType
{
    /**
     * @var float
     */
    public $A;

    /**
     * @var float
     */
    public $H;

    /**
     * @var float
     */
    public $S;

    /**
     * @var float
     * Gets the Lightness component in the range from 0..1 (percentage).
     */
    public $L;

    /**
     * @method bool Equals(\System\Object $obj)
     * @method \Avalonia\Media\Color ToRgb(float $hue, float $saturation, float $lightness, float $alpha)
     * @method \Avalonia\Media\HsvColor ToHsv(float $hue, float $saturation, float $lightness, float $alpha)
     */
    /**
     * @param \Avalonia\Media\HslColor $other
     * @return bool
     */
    public function Equals($other) {}

    /**
     * Gets a hashcode for this object. Hashcode is not guaranteed to be unique.
     * @return int The hashcode for this object.
     */
    public function GetHashCode() {}

    /**
     * Returns the RGB color model equivalent of this HSL color.
     * @return \Avalonia\Media\Color The RGB equivalent color.
     */
    public function ToRgb() {}

    /**
     * Returns the HSV color model equivalent of this HSL color.
     * @return \Avalonia\Media\HsvColor The HSV equivalent color.
     */
    public function ToHsv() {}

    /**
     * @return string
     */
    public function ToString() {}

    /**
     * Parses an HSL color string.
     * @param string $s The HSL color string to parse.
     * @return \Avalonia\Media\HslColor The parsed .
     */
    public static function Parse($s) {}

    /**
     * Creates a new  from individual color component values.
     * @param float $a The Alpha (transparency) component in the range from 0..1.
     * @param float $h The Hue component in the range from 0..360.
     * @param float $s The Saturation component in the range from 0..1.
     * @param float $l The Lightness component in the range from 0..1.
     * @return \Avalonia\Media\HslColor A new  built from the individual color component values.
     */
    public static function FromAhsl($a, $h, $s, $l) {}

    /**
     * Creates a new  from individual color component values.
     * @param float $h The Hue component in the range from 0..360.
     * @param float $s The Saturation component in the range from 0..1.
     * @param float $l The Lightness component in the range from 0..1.
     * @return \Avalonia\Media\HslColor A new  built from the individual color component values.
     */
    public static function FromHsl($h, $s, $l) {}

}
