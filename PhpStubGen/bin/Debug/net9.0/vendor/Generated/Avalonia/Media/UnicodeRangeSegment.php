<?php
declare(strict_types=1);

namespace Avalonia\Media;

/**
 * Stub generated from .NET type Avalonia.Media.UnicodeRangeSegment
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class UnicodeRangeSegment extends \System\ValueType
{
    /**
     * @var int
     * Get the start of the segment.
     */
    public $Start;

    /**
     * @var int
     * Get the end of the segment.
     */
    public $End;

    /**
     * @method bool Equals(\Avalonia\Media\UnicodeRangeSegment $other)
     */
    /**
     * Determines if given value is inside the range segment.
     * @param int $value The value to verify.
     * @return bool true If given value is inside the range segment, false otherwise.
     */
    public function IsInRange($value) {}

    /**
     * Parses a .
     * @param string $s The string to parse.
     * @return \Avalonia\Media\UnicodeRangeSegment The parsed .
     */
    public static function Parse($s) {}

    /**
     * @return string
     */
    public function ToString() {}

    /**
     * @return int
     */
    public function GetHashCode() {}

    /**
     * @param \System\Object $obj
     * @return bool
     */
    public function Equals($obj) {}

}
