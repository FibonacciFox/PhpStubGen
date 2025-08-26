<?php
declare(strict_types=1);

namespace Avalonia\Media\TextFormatting;

/**
 * Stub generated from .NET type Avalonia.Media.TextFormatting.TextRange
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * References a portion of a text buffer.
 */
class TextRange extends \System\ValueType
{
    /**
     * @var int
     * Gets the start.
     */
    public $Start;

    /**
     * @var int
     * Gets the length.
     */
    public $Length;

    /**
     * @var int
     * Gets the end.
     */
    public $End;

    /**
     * @method bool Equals(\Avalonia\Media\TextFormatting\TextRange $other)
     */
    /**
     * Returns a specified number of contiguous elements from the start of the slice.
     * @param int $length The number of elements to return.
     * @return \Avalonia\Media\TextFormatting\TextRange A  that contains the specified number of elements from the start of this slice.
     */
    public function Take($length) {}

    /**
     * Bypasses a specified number of elements in the slice and then returns the remaining elements.
     * @param int $length The number of elements to skip before returning the remaining elements.
     * @return \Avalonia\Media\TextFormatting\TextRange A  that contains the elements that occur after the specified index in this slice.
     */
    public function Skip($length) {}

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
