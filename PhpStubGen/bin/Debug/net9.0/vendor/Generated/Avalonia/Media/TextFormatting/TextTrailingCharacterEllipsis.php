<?php
declare(strict_types=1);

namespace Avalonia\Media\TextFormatting;

/**
 * Stub generated from .NET type Avalonia.Media.TextFormatting.TextTrailingCharacterEllipsis
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A collapsing properties to collapse whole line toward the end at character granularity.
 */
class TextTrailingCharacterEllipsis extends \Avalonia\Media\TextFormatting\TextCollapsingProperties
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
