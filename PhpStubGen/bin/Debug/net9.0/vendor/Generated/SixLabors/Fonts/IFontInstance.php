<?php
declare(strict_types=1);

namespace SixLabors\Fonts;

/**
 * Stub generated from .NET type SixLabors.Fonts.IFontInstance
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a font instance, which is a set of glyphs under a specific style (regular, italic, bold etc)
 */
interface IFontInstance
{
    /**
     * @property \SixLabors\Fonts\FontDescription $Description Gets the basic descripton of the font instance type.
     * @property int $EmSize Gets the EM size of the font
     * @property int $LineHeight Gets the line height
     * @property int $Ascender Gets the ascender
     * @property int $Descender Gets the descender
     * @property int $LineGap Gets the line gap
     */
    /**
     * Gets a specific glyph
     * @param int $codePoint the code point to get the glyph from
     * @return \SixLabors\Fonts\GlyphInstance The glyph to find.
     */
    public function GetGlyph($codePoint);

    /**
     * Get the kerning offset that should be applied between 2 glyphs.
     * @param \SixLabors\Fonts\GlyphInstance $glyph the new glyph
     * @param \SixLabors\Fonts\GlyphInstance $previousGlyph the previous glyph in the rendered font
     * @return \System\Numerics\Vector2 Returns the offset that should be offset between the 2 glyphs
     */
    public function GetOffset($glyph, $previousGlyph);

}
