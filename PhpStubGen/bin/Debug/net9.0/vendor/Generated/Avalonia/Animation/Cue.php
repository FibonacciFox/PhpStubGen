<?php
declare(strict_types=1);

namespace Avalonia\Animation;

/**
 * Stub generated from .NET type Avalonia.Animation.Cue
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Determines the time index for a .
 */
class Cue extends \System\ValueType
{
    /**
     * @var float
     * The normalized percent value, ranging from 0.0 to 1.0
     */
    public $CueValue;

    /**
     * @method bool Equals(\System\Object $obj)
     * @method bool Equals(\Avalonia\Animation\Cue $other)
     */
    /**
     * Parses a string to a  object.
     * @param string $value
     * @param \System\Globalization\CultureInfo $culture
     * @return \Avalonia\Animation\Cue
     */
    public static function Parse($value, $culture) {}

    /**
     * Checks for equality between a and a  value.
     * @param float $other
     * @return bool
     */
    public function Equals($other) {}

    /**
     * @return string
     */
    public function ToString() {}

    /**
     * @return int
     */
    public function GetHashCode() {}

}
