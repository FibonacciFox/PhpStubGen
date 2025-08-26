<?php
declare(strict_types=1);

namespace Avalonia\Media\TextFormatting;

/**
 * Stub generated from .NET type Avalonia.Media.TextFormatting.TextParagraphProperties
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides a set of properties that are used during the paragraph layout.
 */
abstract class TextParagraphProperties
{
    /**
     * @var \Avalonia\Media\FlowDirection
     * This property specifies whether the primary text advance direction shall be left-to-right, right-to-left.
     */
    public $FlowDirection;

    /**
     * @var \Avalonia\Media\TextAlignment
     * Gets the text alignment.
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
     * Gets the default text style.
     */
    public $DefaultTextRunProperties;

    /**
     * @var \Avalonia\Media\TextDecorationCollection
     * If not null, text decorations to apply to all runs in the line. This is in addition to any text decorations specified by the TextRunProperties for individual text runs.
     */
    public $TextDecorations;

    /**
     * @var \Avalonia\Media\TextWrapping
     * Gets the text wrapping.
     */
    public $TextWrapping;

    /**
     * @var float
     * Line indentation
     */
    public $Indent;

    /**
     * @var float
     * Get the paragraph indentation.
     */
    public $ParagraphIndent;

    /**
     * @var float
     * Gets the default incremental tab width.
     */
    public $DefaultIncrementalTab;

    /**
     * @var float
     * Gets the letter spacing.
     */
    public $LetterSpacing;

}
