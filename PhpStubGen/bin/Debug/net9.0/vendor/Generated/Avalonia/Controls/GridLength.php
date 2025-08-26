<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.GridLength
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Holds the width or height of a 's column and row definitions.
 */
class GridLength extends \System\ValueType
{
    /**
     * @var \Avalonia\Controls\GridLength
     * Gets an instance of  that indicates that a row or column should auto-size to fit its content.
     */
    public static $Auto;

    /**
     * @var \Avalonia\Controls\GridLength
     * Gets an instance of  that indicates that a row or column should fill its content.
     */
    public static $Star;

    /**
     * @var \Avalonia\Controls\GridUnitType
     * Gets the unit of the .
     */
    public $GridUnitType;

    /**
     * @var bool
     * Gets a value that indicates whether the  has a  of Pixel.
     */
    public $IsAbsolute;

    /**
     * @var bool
     * Gets a value that indicates whether the  has a  of Auto.
     */
    public $IsAuto;

    /**
     * @var bool
     * Gets a value that indicates whether the  has a  of Star.
     */
    public $IsStar;

    /**
     * @var float
     * Gets the length.
     */
    public $Value;

    /**
     * @method bool Equals(\Avalonia\Controls\GridLength $gridLength)
     */
    /**
     * Determines whether the  is equal to the specified object.
     * @param \System\Object $o The object with which to test equality.
     * @return bool True if the objects are equal, otherwise false.
     */
    public function Equals($o) {}

    /**
     * Gets a hash code for the GridLength.
     * @return int The hash code.
     */
    public function GetHashCode() {}

    /**
     * Gets a string representation of the .
     * @return string The string representation.
     */
    public function ToString() {}

    /**
     * Parses a string to return a .
     * @param string $s The string.
     * @return \Avalonia\Controls\GridLength The .
     */
    public static function Parse($s) {}

}
