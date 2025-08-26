<?php
declare(strict_types=1);

namespace SkiaSharp;

/**
 * Stub generated from .NET type SkiaSharp.SKFont
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * To be added.
 */
class SKFont extends \SkiaSharp\SKObject
{
    /**
     * @var bool
     * To be added.
     */
    public $ForceAutoHinting;

    /**
     * @var bool
     * To be added.
     */
    public $EmbeddedBitmaps;

    /**
     * @var bool
     * To be added.
     */
    public $Subpixel;

    /**
     * @var bool
     * To be added.
     */
    public $LinearMetrics;

    /**
     * @var bool
     * To be added.
     */
    public $Embolden;

    /**
     * @var bool
     * To be added.
     */
    public $BaselineSnap;

    /**
     * @var \SkiaSharp\SKFontEdging
     * To be added.
     */
    public $Edging;

    /**
     * @var \SkiaSharp\SKFontHinting
     * To be added.
     */
    public $Hinting;

    /**
     * @var \SkiaSharp\SKTypeface
     * To be added.
     */
    public $Typeface;

    /**
     * @var float
     * To be added.
     */
    public $Size;

    /**
     * @var float
     * To be added.
     */
    public $ScaleX;

    /**
     * @var float
     * To be added.
     */
    public $SkewX;

    /**
     * @var float
     * To be added.
     */
    public $Spacing;

    /**
     * @var \SkiaSharp\SKFontMetrics
     * To be added.
     */
    public $Metrics;

    /**
     * @method bool ContainsGlyphs(\System\IntPtr $text, int $length, \SkiaSharp\SKTextEncoding $encoding)
     * @method int CountGlyphs(\System\IntPtr $text, int $length, \SkiaSharp\SKTextEncoding $encoding)
     */
    /**
     * To be added.
     * @param int $codepoint To be added.
     * @return int To be added.
     */
    public function GetGlyph($codepoint) {}

    /**
     * To be added.
     * @param int $codepoint To be added.
     * @return bool To be added.
     */
    public function ContainsGlyph($codepoint) {}

    /**
     * To be added.
     * @param string $text To be added.
     * @return bool To be added.
     */
    public function ContainsGlyphs($text) {}

    /**
     * To be added.
     * @param string $text To be added.
     * @return int To be added.
     */
    public function CountGlyphs($text) {}

    /**
     * To be added.
     * @param int $glyph To be added.
     * @return \SkiaSharp\SKPath To be added.
     */
    public function GetGlyphPath($glyph) {}

}
