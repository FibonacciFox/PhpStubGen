<?php
declare(strict_types=1);

namespace Avalonia\Media;

/**
 * Stub generated from .NET type Avalonia.Media.IGlyphTypeface
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface IGlyphTypeface extends \System\IDisposable
{
    /**
     * @property string $FamilyName Gets the family name for the  object.
     * @property \Avalonia\Media\FontWeight $Weight Gets the designed weight of the font represented by the  object.
     * @property \Avalonia\Media\FontStyle $Style Gets the style for the  object.
     * @property \Avalonia\Media\FontStretch $Stretch Gets the  value for the  object.
     * @property int $GlyphCount Gets the number of glyphs held by this glyph typeface.
     * @property \Avalonia\Media\FontMetrics $Metrics Gets the font metrics.
     * @property \Avalonia\Media\FontSimulations $FontSimulations Gets the algorithmic style simulations applied to this glyph typeface.
     */
    /**
     * Returns an glyph index for the specified codepoint.
     * @param int $codepoint The codepoint.
     * @return int A glyph index.
     */
    public function GetGlyph($codepoint);

    /**
     * Returns the glyph advance for the specified glyph.
     * @param int $glyph The glyph.
     * @return int The advance.
     */
    public function GetGlyphAdvance($glyph);

}
