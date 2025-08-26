<?php
declare(strict_types=1);

namespace Avalonia\Media\TextFormatting;

/**
 * Stub generated from .NET type Avalonia.Media.TextFormatting.TextFormatter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a base class for text formatting.
 */
abstract class TextFormatter
{
    /**
     * @var \Avalonia\Media\TextFormatting\TextFormatter
     * Gets the current  that is used for non complex text formatting.
     */
    public static $Current;

    /**
     * Formats a text line.
     * @param \Avalonia\Media\TextFormatting\ITextSource $textSource The text source.
     * @param int $firstTextSourceIndex The first character index to start the text line from.
     * @param float $paragraphWidth A  value that specifies the width of the paragraph that the line fills.
     * @param \Avalonia\Media\TextFormatting\TextParagraphProperties $paragraphProperties A  value that represents paragraph properties, such as TextWrapping, TextAlignment, or TextStyle.
     * @param \Avalonia\Media\TextFormatting\TextLineBreak $previousLineBreak A  value that specifies the text formatter state, in terms of where the previous line in the paragraph was broken by the text formatting process.
     * @return \Avalonia\Media\TextFormatting\TextLine The formatted line.
     */
    public function FormatLine($textSource, $firstTextSourceIndex, $paragraphWidth, $paragraphProperties, $previousLineBreak = null) {}

    /**
     * Creates a shaped symbol.
     * @param \Avalonia\Media\TextFormatting\TextRun $textRun The symbol run to shape.
     * @param \Avalonia\Media\FlowDirection $flowDirection The flow direction.
     * @return \Avalonia\Media\TextFormatting\ShapedTextRun The shaped symbol.
     */
    public static function CreateSymbol($textRun, $flowDirection) {}

}
