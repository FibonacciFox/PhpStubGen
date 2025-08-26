<?php
declare(strict_types=1);

namespace Avalonia\Media\TextFormatting;

/**
 * Stub generated from .NET type Avalonia.Media.TextFormatting.TextLayout
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a multi line text layout.
 */
class TextLayout implements \System\IDisposable
{
    /**
     * @var float
     * Gets or sets the height of each line of text.
     */
    public $LineHeight;

    /**
     * @var float
     * Gets the maximum width.
     */
    public $MaxWidth;

    /**
     * @var float
     * Gets the maximum height.
     */
    public $MaxHeight;

    /**
     * @var int
     * Gets the maximum number of text lines.
     */
    public $MaxLines;

    /**
     * @var float
     * Gets the text spacing.
     */
    public $LetterSpacing;

    /**
     * @var float
     * The distance from the top of the first line to the bottom of the last line.
     */
    public $Height;

    /**
     * @var float
     * The distance from the topmost black pixel of the first line to the bottommost black pixel of the last line.
     */
    public $Extent;

    /**
     * @var float
     * The distance from the top of the first line to the baseline of the first line.
     */
    public $Baseline;

    /**
     * @var float
     * The distance from the bottom of the last line to the extent bottom.
     */
    public $OverhangAfter;

    /**
     * @var float
     * The maximum distance from the leading black pixel to the leading alignment point of a line.
     */
    public $OverhangLeading;

    /**
     * @var float
     * The maximum distance from the trailing black pixel to the trailing alignment point of a line.
     */
    public $OverhangTrailing;

    /**
     * @var float
     * The maximum advance width between the leading and trailing alignment points of a line, excluding the width of whitespace characters at the end of the line.
     */
    public $Width;

    /**
     * @var float
     * The maximum advance width between the leading and trailing alignment points of a line, including the width of whitespace characters at the end of the line.
     */
    public $WidthIncludingTrailingWhitespace;

    /**
     * Draws the text layout.
     * @param \Avalonia\Media\DrawingContext $context The drawing context.
     * @param \Avalonia\Point $origin The origin.
     * @return void
     */
    public function Draw($context, $origin) {}

    /**
     * Get the pixel location relative to the top-left of the layout box given the text position.
     * @param int $textPosition The text position.
     * @return \Avalonia\Rect
     */
    public function HitTestTextPosition($textPosition) {}

    /**
     * @param int $charIndex
     * @param bool $trailingEdge
     * @return int
     */
    public function GetLineIndexFromCharacterIndex($charIndex, $trailingEdge) {}

    /**
     * @return void
     */
    public function Dispose() {}

}
