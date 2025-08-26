<?php
declare(strict_types=1);

namespace Avalonia\Media\TextFormatting;

/**
 * Stub generated from .NET type Avalonia.Media.TextFormatting.GenericTextParagraphProperties
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Generic implementation of TextParagraphProperties
 */
class GenericTextParagraphProperties extends \Avalonia\Media\TextFormatting\TextParagraphProperties
{
    /**
     * @var \Avalonia\Media\FlowDirection
     * This property specifies whether the primary text advance direction shall be left-to-right, right-to-left, or top-to-bottom.
     */
    public $FlowDirection;

    /**
     * @var \Avalonia\Media\TextAlignment
     * This property describes how inline content of a block is aligned.
     */
    public $TextAlignment;

    /**
     * @var float
     * Paragraph's line height
     */
    public $LineHeight;

    /**
     * @var bool
     * Indicates the first line of the paragraph.
     */
    public $FirstLineInParagraph;

    /**
     * @var bool
     * If true, the formatted line may always be collapsed. If false (the default), only lines that overflow the paragraph width are collapsed.
     */
    public $AlwaysCollapsible;

    /**
     * @var \Avalonia\Media\TextFormatting\TextRunProperties
     * Paragraph's default run properties
     */
    public $DefaultTextRunProperties;

    /**
     * @var \Avalonia\Media\TextWrapping
     * This property controls whether or not text wraps when it reaches the flow edge of its containing block box
     */
    public $TextWrapping;

    /**
     * @var float
     * Line indentation
     */
    public $Indent;

    /**
     * @var float
     * The letter spacing
     */
    public $LetterSpacing;

}
