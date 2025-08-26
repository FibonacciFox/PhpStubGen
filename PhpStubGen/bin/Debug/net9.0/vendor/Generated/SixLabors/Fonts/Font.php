<?php
declare(strict_types=1);

namespace SixLabors\Fonts;

/**
 * Stub generated from .NET type SixLabors.Fonts.Font
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines a particular format for text, including font face, size, and style attributes. This class cannot be inherited.
 */
class Font
{
    /**
     * @var \SixLabors\Fonts\FontFamily
     * Gets the family.
     */
    public $Family;

    /**
     * @var string
     * Gets the name.
     */
    public $Name;

    /**
     * @var float
     * Gets the size.
     */
    public $Size;

    /**
     * @var bool
     * Gets a value indicating whether this  is bold.
     */
    public $Bold;

    /**
     * @var bool
     * Gets a value indicating whether this  is italic.
     */
    public $Italic;

    /**
     * @var int
     * Gets the size of the em.
     */
    public $EmSize;

    /**
     * @var int
     * Gets the ascender (from the OS/2 table field TypoAscender).
     */
    public $Ascender;

    /**
     * @var int
     * Gets the descender (from the OS/2 table field TypoDescender).
     */
    public $Descender;

    /**
     * @var int
     * Gets the line gap (from the OS/2 table field TypoLineGap).
     */
    public $LineGap;

    /**
     * @var int
     * Gets the line height.
     */
    public $LineHeight;

    /**
     * @var \SixLabors\Fonts\IFontInstance
     * Gets the font instance.
     */
    public $Instance;

    /**
     * Gets the glyph.
     * @param int $codePoint The code point of the character.
     * @return \SixLabors\Fonts\Glyph Returns the glyph
     */
    public function GetGlyph($codePoint) {}

}
