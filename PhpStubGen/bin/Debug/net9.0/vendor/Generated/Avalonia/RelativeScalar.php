<?php
declare(strict_types=1);

namespace Avalonia;

/**
 * Stub generated from .NET type Avalonia.RelativeScalar
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines a scalar value that may be defined relative to a containing element.
 */
class RelativeScalar extends \System\ValueType
{
    /**
     * @var float
     * Gets the scalar.
     */
    public $Scalar;

    /**
     * @var \Avalonia\RelativeUnit
     * Gets the unit.
     */
    public $Unit;

    /**
     * @var \Avalonia\RelativeScalar
     * The value at the beginning of the range
     */
    public static $Beginning;

    /**
     * @var \Avalonia\RelativeScalar
     * The value at the middle of the range
     */
    public static $Middle;

    /**
     * @var \Avalonia\RelativeScalar
     * The value at the end of the range
     */
    public static $End;

    /**
     * @method bool Equals(\System\Object $obj)
     */
    /**
     * @param \Avalonia\RelativeScalar $other
     * @return bool
     */
    public function Equals($other) {}

    /**
     * @return int
     */
    public function GetHashCode() {}

    /**
     * Converts a  into a final value.
     * @param float $size
     * @return float The origin point in pixels.
     */
    public function ToValue($size) {}

    /**
     * Parses a  string.
     * @param string $s The string.
     * @return \Avalonia\RelativeScalar The parsed .
     */
    public static function Parse($s) {}

    /**
     * Returns a String representing this RelativeScalar instance.
     * @return string The string representation.
     */
    public function ToString() {}

}
