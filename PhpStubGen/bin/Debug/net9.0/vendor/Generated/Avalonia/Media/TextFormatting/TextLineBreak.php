<?php
declare(strict_types=1);

namespace Avalonia\Media\TextFormatting;

/**
 * Stub generated from .NET type Avalonia.Media.TextFormatting.TextLineBreak
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class TextLineBreak
{
    /**
     * @var \Avalonia\Media\TextFormatting\TextEndOfLine
     * Get the end of line run.
     */
    public $TextEndOfLine;

    /**
     * @var \Avalonia\Media\FlowDirection
     * Get the flow direction for remaining characters.
     */
    public $FlowDirection;

    /**
     * @var bool
     * Gets whether there were remaining runs after this line break, that were split up by the  during the formatting process.
     */
    public $IsSplit;

}
