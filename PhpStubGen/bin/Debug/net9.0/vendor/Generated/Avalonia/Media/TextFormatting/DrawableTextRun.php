<?php
declare(strict_types=1);

namespace Avalonia\Media\TextFormatting;

/**
 * Stub generated from .NET type Avalonia.Media.TextFormatting.DrawableTextRun
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A text run that supports drawing content.
 */
abstract class DrawableTextRun extends \Avalonia\Media\TextFormatting\TextRun
{
    /**
     * @var \Avalonia\Size
     * Gets the size.
     */
    public $Size;

    /**
     * @var float
     * Run baseline in ratio relative to run height
     */
    public $Baseline;

    /**
     * Draws the  at the given origin.
     * @param \Avalonia\Media\DrawingContext $drawingContext The drawing context.
     * @param \Avalonia\Point $origin The origin.
     * @return void
     */
    public function Draw($drawingContext, $origin) {}

}
