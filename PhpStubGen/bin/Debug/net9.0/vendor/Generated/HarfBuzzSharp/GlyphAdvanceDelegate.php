<?php
declare(strict_types=1);

namespace HarfBuzzSharp;

/**
 * Stub generated from .NET type HarfBuzzSharp.GlyphAdvanceDelegate
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class GlyphAdvanceDelegate extends \System\MulticastDelegate
{
    /**
     * @param \HarfBuzzSharp\Font $font
     * @param \System\Object $fontData
     * @param int $glyph
     * @return int
     */
    public function Invoke($font, $fontData, $glyph) {}

    /**
     * @param \HarfBuzzSharp\Font $font
     * @param \System\Object $fontData
     * @param int $glyph
     * @param \System\AsyncCallback $callback
     * @param \System\Object $object
     * @return \System\IAsyncResult
     */
    public function BeginInvoke($font, $fontData, $glyph, $callback, $object) {}

    /**
     * @param \System\IAsyncResult $result
     * @return int
     */
    public function EndInvoke($result) {}

}
