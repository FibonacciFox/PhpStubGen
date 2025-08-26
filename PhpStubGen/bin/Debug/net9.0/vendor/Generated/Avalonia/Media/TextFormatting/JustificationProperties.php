<?php
declare(strict_types=1);

namespace Avalonia\Media\TextFormatting;

/**
 * Stub generated from .NET type Avalonia.Media.TextFormatting.JustificationProperties
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class JustificationProperties
{
    /**
     * @var float
     * Gets the width in which the range is justified.
     */
    public $Width;

    /**
     * Justifies given text line.
     * @param \Avalonia\Media\TextFormatting\TextLine $textLine Text line to collapse.
     * @return void
     */
    public function Justify($textLine) {}

}
