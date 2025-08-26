<?php
declare(strict_types=1);

namespace Avalonia\Media\TextFormatting;

/**
 * Stub generated from .NET type Avalonia.Media.TextFormatting.ITextSource
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Produces  objects that are used by the .
 */
interface ITextSource
{
    /**
     * Gets a  for specified text source index.
     * @param int $textSourceIndex The text source index.
     * @return \Avalonia\Media\TextFormatting\TextRun The text run.
     */
    public function GetTextRun($textSourceIndex);

}
