<?php
declare(strict_types=1);

namespace SkiaSharp;

/**
 * Stub generated from .NET type SkiaSharp.SKHighContrastConfig
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * High contrast configuration settings for use with .
 */
class SKHighContrastConfig extends \System\ValueType
{
    /**
     * @var bool
     * Gets a value indicating if the configuration is valid.
     */
    public $IsValid;

    /**
     * @var bool
     * Gets or sets a value indicating whether the color will be converted to grayscale.
     */
    public $Grayscale;

    /**
     * @var \SkiaSharp\SKHighContrastConfigInvertStyle
     * Gets or sets a value indicating whether to invert brightness, lightness, or neither.
     */
    public $InvertStyle;

    /**
     * @var float
     * Gets or sets the amount to adjust the contrast by, in the range -1.0 through 1.0..
     */
    public $Contrast;

    /**
     * @method bool Equals(\System\Object $obj)
     */
    /**
     * To be added.
     * @param \SkiaSharp\SKHighContrastConfig $obj To be added.
     * @return bool To be added.
     */
    public function Equals($obj) {}

    /**
     * To be added.
     * @return int To be added.
     */
    public function GetHashCode() {}

}
