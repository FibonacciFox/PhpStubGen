<?php
declare(strict_types=1);

namespace Avalonia\Media;

/**
 * Stub generated from .NET type Avalonia.Media.HsvColor
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines a color using the hue/saturation/value (HSV) model. This uses a cylindrical-coordinate representation of a color.
 */
class HsvColor extends \System\ValueType
{
    /**
     * @var float
     * Gets the Alpha (transparency) component in the range from 0..1 (percentage).
     */
    public $A;

    /**
     * @var float
     * Gets the Hue component in the range from 0..360 (degrees). This is the color's location, in degrees, on a color wheel/circle from 0 to 360. Note that 360 is equivalent to 0 and will be adjusted automatically.
     */
    public $H;

    /**
     * @var float
     * Gets the Saturation component in the range from 0..1 (percentage).
     */
    public $S;

    /**
     * @var float
     * Gets the Value (or Brightness/Intensity) component in the range from 0..1 (percentage).
     */
    public $V;

    /**
     * @method bool Equals(\System\Object $obj)
     * @method \Avalonia\Media\Color ToRgb(float $hue, float $saturation, float $value, float $alpha)
     * @method \Avalonia\Media\HslColor ToHsl(float $hue, float $saturation, float $value, float $alpha)
     */
    /**
     * @param \Avalonia\Media\HsvColor $other
     * @return bool
     */
    public function Equals($other) {}

    /**
     * Gets a hashcode for this object. Hashcode is not guaranteed to be unique.
     * @return int The hashcode for this object.
     */
    public function GetHashCode() {}

    /**
     * Returns the RGB color model equivalent of this HSV color.
     * @return \Avalonia\Media\Color The RGB equivalent color.
     */
    public function ToRgb() {}

    /**
     * Returns the HSL color model equivalent of this HSV color.
     * @return \Avalonia\Media\HslColor The HSL equivalent color.
     */
    public function ToHsl() {}

    /**
     * @return string
     */
    public function ToString() {}

    /**
     * Parses an HSV color string.
     * @param string $s The HSV color string to parse.
     * @return \Avalonia\Media\HsvColor The parsed .
     */
    public static function Parse($s) {}

    /**
     * Creates a new  from individual color component values.
     * @param float $a The Alpha (transparency) component in the range from 0..1.
     * @param float $h The Hue component in the range from 0..360.
     * @param float $s The Saturation component in the range from 0..1.
     * @param float $v The Value component in the range from 0..1.
     * @return \Avalonia\Media\HsvColor A new  built from the individual color component values.
     */
    public static function FromAhsv($a, $h, $s, $v) {}

    /**
     * Creates a new  from individual color component values.
     * @param float $h The Hue component in the range from 0..360.
     * @param float $s The Saturation component in the range from 0..1.
     * @param float $v The Value component in the range from 0..1.
     * @return \Avalonia\Media\HsvColor A new  built from the individual color component values.
     */
    public static function FromHsv($h, $s, $v) {}

}
