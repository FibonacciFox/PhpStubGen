<?php
declare(strict_types=1);

namespace Avalonia\Animation;

/**
 * Stub generated from .NET type Avalonia.Animation.IterationCount
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Determines the number of iterations of an animation. Also defines its repeat behavior.
 */
class IterationCount extends \System\ValueType
{
    /**
     * @var \Avalonia\Animation\IterationCount
     * Gets an instance of  that indicates that an animation should repeat forever.
     */
    public static $Infinite;

    /**
     * @var \Avalonia\Animation\IterationType
     * Gets the unit of the .
     */
    public $RepeatType;

    /**
     * @var bool
     * Gets a value that indicates whether the  is set to Infinite.
     */
    public $IsInfinite;

    /**
     * @var int
     * Gets the number of repeat iterations.
     */
    public $Value;

    /**
     * @method bool Equals(\Avalonia\Animation\IterationCount $IterationCount)
     */
    /**
     * Determines whether the  is equal to the specified object.
     * @param \System\Object $o The object with which to test equality.
     * @return bool True if the objects are equal, otherwise false.
     */
    public function Equals($o) {}

    /**
     * Gets a hash code for the IterationCount.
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
     * @return \Avalonia\Animation\IterationCount The .
     */
    public static function Parse($s) {}

}
