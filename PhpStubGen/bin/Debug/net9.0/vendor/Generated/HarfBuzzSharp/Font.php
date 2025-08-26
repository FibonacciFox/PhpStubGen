<?php
declare(strict_types=1);

namespace HarfBuzzSharp;

/**
 * Stub generated from .NET type HarfBuzzSharp.Font
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class Font extends \HarfBuzzSharp\NativeObject
{
    /**
     * @var \HarfBuzzSharp\Font
     */
    public $Parent;

    /**
     * @var \HarfBuzzSharp\OpenTypeMetrics
     */
    public $OpenTypeMetrics;

    /**
     * @var array
     */
    public $SupportedShapers;

    /**
     * @method void SetFontFunctions(\HarfBuzzSharp\FontFunctions $fontFunctions, \System\Object $fontData)
     * @method void SetFontFunctions(\HarfBuzzSharp\FontFunctions $fontFunctions, \System\Object $fontData, \HarfBuzzSharp\ReleaseDelegate $destroy)
     */
    /**
     * @param \HarfBuzzSharp\FontFunctions $fontFunctions
     * @return void
     */
    public function SetFontFunctions($fontFunctions) {}

    /**
     * @param int $xScale
     * @param int $yScale
     * @return void
     */
    public function SetScale($xScale, $yScale) {}

    /**
     * @param int $glyph
     * @return int
     */
    public function GetHorizontalGlyphAdvance($glyph) {}

    /**
     * @param int $glyph
     * @return int
     */
    public function GetVerticalGlyphAdvance($glyph) {}

    /**
     * @param \System\IntPtr $firstGlyph
     * @param int $count
     * @return array
     */
    public function GetHorizontalGlyphAdvances($firstGlyph, $count) {}

    /**
     * @param \System\IntPtr $firstGlyph
     * @param int $count
     * @return array
     */
    public function GetVerticalGlyphAdvances($firstGlyph, $count) {}

    /**
     * @param int $leftGlyph
     * @param int $rightGlyph
     * @return int
     */
    public function GetHorizontalGlyphKerning($leftGlyph, $rightGlyph) {}

    /**
     * @param \HarfBuzzSharp\Direction $direction
     * @return \HarfBuzzSharp\FontExtents
     */
    public function GetFontExtentsForDirection($direction) {}

    /**
     * @param \System\IntPtr $firstGlyph
     * @param int $count
     * @param \HarfBuzzSharp\Direction $direction
     * @return array
     */
    public function GetGlyphAdvancesForDirection($firstGlyph, $count, $direction) {}

    /**
     * @param int $glyph
     * @return string
     */
    public function GlyphToString($glyph) {}

    /**
     * @return void
     */
    public function SetFunctionsOpenType() {}

    /**
     * @param \HarfBuzzSharp\Buffer $buffer
     * @param array $features
     * @return void
     */
    public function Shape($buffer, $features) {}

}
