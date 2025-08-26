<?php
declare(strict_types=1);

namespace SixLabors\Fonts;

/**
 * Stub generated from .NET type SixLabors.Fonts.FontFamily
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines a group of type faces having a similar basic design and certain variations in styles. This class cannot be inherited.
 */
class FontFamily
{
    /**
     * @var string
     * Gets the name of the .
     */
    public $Name;

    /**
     * @var \System\Globalization\CultureInfo
     * Gets the culture this  was created against.
     */
    public $Culture;

    /**
     * Determines whether the specified  is available.
     * @param \SixLabors\Fonts\FontStyle $style The style.
     * @return bool true if the specified  is available; otherwise, false.
     */
    public function IsStyleAvailable($style) {}

    /**
     * Returns a  that represents this instance.
     * @return string A  that represents this instance.
     */
    public function ToString() {}

    /**
     * @param \System\Object $obj
     * @return bool
     */
    public function Equals($obj) {}

    /**
     * @return int
     */
    public function GetHashCode() {}

}
