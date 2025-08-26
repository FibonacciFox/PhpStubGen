<?php
declare(strict_types=1);

namespace Avalonia\Media\TextFormatting;

/**
 * Stub generated from .NET type Avalonia.Media.TextFormatting.TextCollapsingProperties
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Properties of text collapsing.
 */
abstract class TextCollapsingProperties
{
    /**
     * @var float
     * Gets the width in which the collapsible range is constrained to.
     */
    public $Width;

    /**
     * @var \Avalonia\Media\TextFormatting\TextRun
     * Gets the text run that is used as collapsing symbol.
     */
    public $Symbol;

    /**
     * @var \Avalonia\Media\FlowDirection
     * Gets the flow direction that is used for collapsing.
     */
    public $FlowDirection;

    /**
     * Collapses given text line.
     * @param \Avalonia\Media\TextFormatting\TextLine $textLine Text line to collapse.
     * @return array
     */
    public function Collapse($textLine) {}

    /**
     * Creates a list of runs for given collapsed length which includes specified symbol at the end.
     * @param \Avalonia\Media\TextFormatting\TextLine $textLine The text line.
     * @param int $collapsedLength The collapsed length.
     * @param \Avalonia\Media\FlowDirection $flowDirection The flow direction.
     * @param \Avalonia\Media\TextFormatting\TextRun $shapedSymbol The symbol.
     * @return array List of remaining runs.
     */
    public static function CreateCollapsedRuns($textLine, $collapsedLength, $flowDirection, $shapedSymbol) {}

}
