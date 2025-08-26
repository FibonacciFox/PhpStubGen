<?php
declare(strict_types=1);

namespace Avalonia\Media\TextFormatting;

/**
 * Stub generated from .NET type Avalonia.Media.TextFormatting.ShapedTextRun
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A text run that holds shaped characters.
 */
class ShapedTextRun extends \Avalonia\Media\TextFormatting\DrawableTextRun implements \System\IDisposable
{
    /**
     * @var bool
     */
    public $IsReversed;

    /**
     * @var int
     */
    public $BidiLevel;

    /**
     * @var \Avalonia\Media\TextFormatting\ShapedBuffer
     */
    public $ShapedBuffer;

    /**
     * @var \Avalonia\Media\TextFormatting\TextRunProperties
     */
    public $Properties;

    /**
     * @var int
     */
    public $Length;

    /**
     * @var \Avalonia\Media\TextFormatting\TextMetrics
     */
    public $TextMetrics;

    /**
     * @var float
     */
    public $Baseline;

    /**
     * @var \Avalonia\Size
     */
    public $Size;

    /**
     * @var \Avalonia\Media\GlyphRun
     */
    public $GlyphRun;

    /**
     * @param \Avalonia\Media\DrawingContext $drawingContext
     * @param \Avalonia\Point $origin
     * @return void
     */
    public function Draw($drawingContext, $origin) {}

    /**
     * @return void
     */
    public function Dispose() {}

}
