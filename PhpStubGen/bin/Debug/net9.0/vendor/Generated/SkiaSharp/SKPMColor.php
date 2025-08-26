<?php
declare(strict_types=1);

namespace SkiaSharp;

/**
 * Stub generated from .NET type SkiaSharp.SKPMColor
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * 32-bit ARGB premultiplied color value.
 */
class SKPMColor extends \System\ValueType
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
     * @method array PreMultiply(array $colors)
     * @method array UnPreMultiply(array $pmcolors)
     * @method bool Equals(\System\Object $other)
     */
    /**
     * Converts an unpremultiplied  to a premultiplied .
     * @param \SkiaSharp\SKColor $color The unpremultiplied color to convert.
     * @return \SkiaSharp\SKPMColor Returns the new premultiplied .
     */
    public static function PreMultiply($color) {}

    /**
     * Converts a premultiplied  to the unpremultiplied .
     * @param \SkiaSharp\SKPMColor $pmcolor The premultiplied color to convert.
     * @return \SkiaSharp\SKColor Returns the new unpremultiplied .
     */
    public static function UnPreMultiply($pmcolor) {}

    /**
     * Returns the color as a string in the format: #AARRGGBB.
     * @return string
     */
    public function ToString() {}

    /**
     * Determines whether the specified object is equal to the current object.
     * @param \SkiaSharp\SKPMColor $obj To be added.
     * @return bool Returns  if the specified object is equal to the current object; otherwise, .
     */
    public function Equals($obj) {}

    /**
     * Serves as the default hash function.
     * @return int Returns a hash code for the current object.
     */
    public function GetHashCode() {}

}
