<?php
declare(strict_types=1);

namespace SixLabors\Fonts;

/**
 * Stub generated from .NET type SixLabors.Fonts.FontInstance
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * provide metadata about a font.
 */
class FontInstance implements \SixLabors\Fonts\IFontInstance
{
    /**
     * @var int
     * Gets the height of the line.
     */
    public $LineHeight;

    /**
     * @var int
     * Gets the ascender.
     */
    public $Ascender;

    /**
     * @var int
     * Gets the descender.
     */
    public $Descender;

    /**
     * @var int
     * Gets the line gap.
     */
    public $LineGap;

    /**
     * @var int
     * Gets the size of the em.
     */
    public $EmSize;

    /**
     * @var \SixLabors\Fonts\FontDescription
     */
    public $Description;

    /**
     * @method \SixLabors\Fonts\FontInstance LoadFont(string $path, int $offset)
     * @method \SixLabors\Fonts\FontInstance LoadFont(\System\IO\Stream $stream)
     * @method array LoadFontCollection(\System\IO\Stream $stream)
     */
    /**
     * Reads a  from the specified stream.
     * @param string $path The file path.
     * @return \SixLabors\Fonts\FontInstance a .
     */
    public static function LoadFont($path) {}

    /**
     * Reads a  from the specified stream.
     * @param string $path The file path.
     * @return array a .
     */
    public static function LoadFontCollection($path) {}

    /**
     * @return \SixLabors\Fonts\FontDescription
     */
    public function get_Description() {}

    /**
     * @return int
     */
    public function get_EmSize() {}

    /**
     * @return int
     */
    public function get_LineHeight() {}

    /**
     * @return int
     */
    public function get_Ascender() {}

    /**
     * @return int
     */
    public function get_Descender() {}

    /**
     * @return int
     */
    public function get_LineGap() {}

    /**
     * Gets a specific glyph
     * @param int $codePoint the code point to get the glyph from
     * @return \SixLabors\Fonts\GlyphInstance The glyph to find.
     */
    public function GetGlyph($codePoint) {}

    /**
     * Get the kerning offset that should be applied between 2 glyphs.
     * @param \SixLabors\Fonts\GlyphInstance $glyph the new glyph
     * @param \SixLabors\Fonts\GlyphInstance $previousGlyph the previous glyph in the rendered font
     * @return \System\Numerics\Vector2 Returns the offset that should be offset between the 2 glyphs
     */
    public function GetOffset($glyph, $previousGlyph) {}

}
