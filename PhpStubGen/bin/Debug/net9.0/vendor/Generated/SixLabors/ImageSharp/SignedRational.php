<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.SignedRational
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a number that can be expressed as a fraction.
 */
class SignedRational extends \System\ValueType
{
    /**
     * @var int
     * Gets the numerator of a number.
     */
    public $Numerator;

    /**
     * @var int
     * Gets the denominator of a number.
     */
    public $Denominator;

    /**
     * @method \SixLabors\ImageSharp\SignedRational FromDouble(float $value, bool $bestPrecision)
     * @method bool Equals(\SixLabors\ImageSharp\SignedRational $other)
     * @method string ToString(\System\IFormatProvider $provider)
     */
    /**
     * Converts the specified  to an instance of this type.
     * @param float $value The  to convert to an instance of this type.
     * @return \SixLabors\ImageSharp\SignedRational The .
     */
    public static function FromDouble($value) {}

    /**
     * @param \System\Object $obj
     * @return bool
     */
    public function Equals($obj) {}

    /**
     * @return int
     */
    public function GetHashCode() {}

    /**
     * Converts a rational number to the nearest .
     * @return float The .
     */
    public function ToDouble() {}

    /**
     * @return string
     */
    public function ToString() {}

}
