<?php
declare(strict_types=1);

namespace HarfBuzzSharp;

/**
 * Stub generated from .NET type HarfBuzzSharp.GlyphKerningDelegate
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class GlyphKerningDelegate extends \System\MulticastDelegate
{
    /**
     * @param \HarfBuzzSharp\Font $font
     * @param \System\Object $fontData
     * @param int $firstGlyph
     * @param int $secondGlyph
     * @return int
     */
    public function Invoke($font, $fontData, $firstGlyph, $secondGlyph) {}

    /**
     * @param \HarfBuzzSharp\Font $font
     * @param \System\Object $fontData
     * @param int $firstGlyph
     * @param int $secondGlyph
     * @param \System\AsyncCallback $callback
     * @param \System\Object $object
     * @return \System\IAsyncResult
     */
    public function BeginInvoke($font, $fontData, $firstGlyph, $secondGlyph, $callback, $object) {}

    /**
     * @param \System\IAsyncResult $result
     * @return int
     */
    public function EndInvoke($result) {}

}
