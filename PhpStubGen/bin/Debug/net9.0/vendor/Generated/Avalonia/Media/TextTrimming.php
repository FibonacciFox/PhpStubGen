<?php
declare(strict_types=1);

namespace Avalonia\Media;

/**
 * Stub generated from .NET type Avalonia.Media.TextTrimming
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Describes how text is trimmed when it overflows.
 */
abstract class TextTrimming
{
    /**
     * @var \Avalonia\Media\TextTrimming
     * Text is not trimmed.
     */
    public static $None;

    /**
     * @var \Avalonia\Media\TextTrimming
     * Text is trimmed at a character boundary. An ellipsis (...) is drawn in place of remaining text.
     */
    public static $CharacterEllipsis;

    /**
     * @var \Avalonia\Media\TextTrimming
     * Text is trimmed at a word boundary. An ellipsis (...) is drawn in place of remaining text.
     */
    public static $WordEllipsis;

    /**
     * @var \Avalonia\Media\TextTrimming
     * Text is trimmed after a given prefix length. An ellipsis (...) is drawn in between prefix and suffix and represents remaining text.
     */
    public static $PrefixCharacterEllipsis;

    /**
     * @var \Avalonia\Media\TextTrimming
     * Text is trimmed at a character boundary starting from the beginning. An ellipsis (...) is drawn in place of remaining text.
     */
    public static $LeadingCharacterEllipsis;

    /**
     * Creates properties that will be used for collapsing lines of text.
     * @param \Avalonia\Media\TextCollapsingCreateInfo $createInfo Contextual info about text that will be collapsed.
     * @return \Avalonia\Media\TextFormatting\TextCollapsingProperties
     */
    public function CreateCollapsingProperties($createInfo) {}

    /**
     * Parses a text trimming string. Names must match static properties defined in this class.
     * @param string $s The text trimming string.
     * @return \Avalonia\Media\TextTrimming The .
     */
    public static function Parse($s) {}

}
