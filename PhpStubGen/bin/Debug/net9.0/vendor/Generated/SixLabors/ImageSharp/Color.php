<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Color
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a color value that is convertible to any  type.
 */
class Color extends \System\ValueType
{
    /**
     * @method bool Equals(\System\Object $obj)
     */
    /**
     * Creates a  from RGBA bytes.
     * @param int $r The red component (0-255).
     * @param int $g The green component (0-255).
     * @param int $b The blue component (0-255).
     * @param int $a The alpha component (0-255).
     * @return \SixLabors\ImageSharp\Color The .
     */
    public static function FromRgba($r, $g, $b, $a) {}

    /**
     * Creates a  from RGB bytes.
     * @param int $r The red component (0-255).
     * @param int $g The green component (0-255).
     * @param int $b The blue component (0-255).
     * @return \SixLabors\ImageSharp\Color The .
     */
    public static function FromRgb($r, $g, $b) {}

    /**
     * Creates a new instance of the  struct from the given hexadecimal string.
     * @param string $hex The hexadecimal representation of the combined color components arranged in rgb, rgba, rrggbb, or rrggbbaa format to match web syntax.
     * @return \SixLabors\ImageSharp\Color The .
     */
    public static function ParseHex($hex) {}

    /**
     * Creates a new instance of the  struct from the given input string.
     * @param string $input The name of the color or the hexadecimal representation of the combined color components arranged in rgb, rgba, rrggbb, or rrggbbaa format to match web syntax.
     * @return \SixLabors\ImageSharp\Color The .
     */
    public static function Parse($input) {}

    /**
     * Alters the alpha channel of the color, returning a new instance.
     * @param float $alpha The new value of alpha [0..1].
     * @return \SixLabors\ImageSharp\Color The color having it's alpha channel altered.
     */
    public function WithAlpha($alpha) {}

    /**
     * Gets the hexadecimal representation of the color instance in rrggbbaa form.
     * @return string A hexadecimal string representation of the value.
     */
    public function ToHex() {}

    /**
     * @return string
     */
    public function ToString() {}

    /**
     * @param \SixLabors\ImageSharp\Color $other
     * @return bool
     */
    public function Equals($other) {}

    /**
     * @return int
     */
    public function GetHashCode() {}

}
