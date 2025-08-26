<?php
declare(strict_types=1);

namespace Avalonia\Media\TextFormatting;

/**
 * Stub generated from .NET type Avalonia.Media.TextFormatting.TextLeadingPrefixCharacterEllipsis
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Ellipsis based on a fixed length leading prefix and suffix growing from the end at character granularity.
 */
class TextLeadingPrefixCharacterEllipsis extends \Avalonia\Media\TextFormatting\TextCollapsingProperties
{
    /**
     * @var float
     */
    public $Width;

    /**
     * @var \Avalonia\Media\TextFormatting\TextRun
     */
    public $Symbol;

    /**
     * @var \Avalonia\Media\FlowDirection
     */
    public $FlowDirection;

    /**
     * @param \Avalonia\Media\TextFormatting\TextLine $textLine
     * @return array
     */
    public function Collapse($textLine) {}

}
