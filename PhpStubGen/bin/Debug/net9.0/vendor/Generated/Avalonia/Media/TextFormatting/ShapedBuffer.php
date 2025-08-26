<?php
declare(strict_types=1);

namespace Avalonia\Media\TextFormatting;

/**
 * Stub generated from .NET type Avalonia.Media.TextFormatting.ShapedBuffer
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class ShapedBuffer implements \System\IDisposable
{
    /**
     * @var int
     * The buffer's length.
     */
    public $Length;

    /**
     * @var \Avalonia\Media\IGlyphTypeface
     * The buffer's glyph typeface.
     */
    public $GlyphTypeface;

    /**
     * @var float
     * The buffers font rendering em size.
     */
    public $FontRenderingEmSize;

    /**
     * @var int
     * The buffer's bidi level.
     */
    public $BidiLevel;

    /**
     * @var bool
     * The buffer's reading direction.
     */
    public $IsLeftToRight;

    /**
     * Reverses the buffer.
     * @return void
     */
    public function Reverse() {}

    /**
     * @return void
     */
    public function Dispose() {}

}
