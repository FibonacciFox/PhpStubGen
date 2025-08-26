<?php
declare(strict_types=1);

namespace Avalonia\Media\TextFormatting;

/**
 * Stub generated from .NET type Avalonia.Media.TextFormatting.TextLineMetrics
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a metric for a  objects, that holds information about ascent, descent, line gap, size and origin of the text line.
 */
class TextLineMetrics extends \System\ValueType
{
    /**
     * @var bool
     * Gets a value that indicates whether content of the line overflows the specified paragraph width.
     */
    public $HasOverflowed;

    /**
     * @var float
     * Gets the height of a line of text.
     */
    public $Height;

    /**
     * @var int
     * Gets the number of newline characters at the end of a line.
     */
    public $NewlineLength;

    /**
     * @var float
     * Gets the distance from the start of a paragraph to the starting point of a line.
     */
    public $Start;

    /**
     * @var float
     * Gets the distance from the top to the baseline of the line of text.
     */
    public $TextBaseline;

    /**
     * @var int
     * Gets the number of whitespace code points beyond the last non-blank character in a line.
     */
    public $TrailingWhitespaceLength;

    /**
     * @var float
     * Gets the width of a line of text, excluding trailing whitespace characters.
     */
    public $Width;

    /**
     * @var float
     * Gets the width of a line of text, including trailing whitespace characters.
     */
    public $WidthIncludingTrailingWhitespace;

    /**
     * @var float
     * Gets the distance from the top-most to bottom-most black pixel in a line.
     */
    public $Extent;

    /**
     * @var float
     * Gets the distance that black pixels extend beyond the bottom alignment edge of a line.
     */
    public $OverhangAfter;

    /**
     * @var float
     * Gets the distance that black pixels extend prior to the left leading alignment edge of the line.
     */
    public $OverhangLeading;

    /**
     * @var float
     * Gets the distance that black pixels extend following the right trailing alignment edge of the line.
     */
    public $OverhangTrailing;

    /**
     * @method bool Equals(\Avalonia\Media\TextFormatting\TextLineMetrics $other)
     */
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
