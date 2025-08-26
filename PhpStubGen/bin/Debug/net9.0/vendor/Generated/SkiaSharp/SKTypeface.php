<?php
declare(strict_types=1);

namespace SkiaSharp;

/**
 * Stub generated from .NET type SkiaSharp.SKTypeface
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a specific typeface and intrinsic style of a font.
 */
class SKTypeface extends \SkiaSharp\SKObject implements \SkiaSharp\ISKReferenceCounted
{
    /**
     * @var \SkiaSharp\SKTypeface
     * Gets the default, Normal typeface.
     */
    public static $Default;

    /**
     * @var string
     * Gets the family name for the typeface.
     */
    public $FamilyName;

    /**
     * @var \SkiaSharp\SKFontStyle
     * Gets the font style for the typeface.
     */
    public $FontStyle;

    /**
     * @var int
     * Gets the font weight for the typeface.
     */
    public $FontWeight;

    /**
     * @var int
     * Gets the font width for the typeface.
     */
    public $FontWidth;

    /**
     * @var \SkiaSharp\SKFontStyleSlant
     * Gets the font slant for the typeface.
     */
    public $FontSlant;

    /**
     * @var bool
     * Gets a value indicating whether the typeface claims to be a bold typeface.
     */
    public $IsBold;

    /**
     * @var bool
     * Gets a value indicating whether the typeface claims to be slanted.
     */
    public $IsItalic;

    /**
     * @var bool
     * Gets a value indicating whether the typeface claims to be fixed-pitch.
     */
    public $IsFixedPitch;

    /**
     * @var \SkiaSharp\SKTypefaceStyle
     * Gets the the typeface's intrinsic style attributes.
     */
    public $Style;

    /**
     * @var int
     * Gets the units-per-em value for this typeface, or zero if there is an error.
     */
    public $UnitsPerEm;

    /**
     * @var int
     * To be added.
     */
    public $GlyphCount;

    /**
     * @var int
     * Gets the number of data tables in the typeface.
     */
    public $TableCount;

    /**
     * @var bool
     */
    public $HasGetKerningPairAdjustments;

    /**
     * @method \SkiaSharp\SKTypeface FromFamilyName(string $familyName, \SkiaSharp\SKTypefaceStyle $style)
     * @method \SkiaSharp\SKTypeface FromFamilyName(string $familyName, int $weight, int $width, \SkiaSharp\SKFontStyleSlant $slant)
     * @method \SkiaSharp\SKTypeface FromFamilyName(string $familyName, \SkiaSharp\SKFontStyle $style)
     * @method \SkiaSharp\SKTypeface FromFamilyName(string $familyName, \SkiaSharp\SKFontStyleWeight $weight, \SkiaSharp\SKFontStyleWidth $width, \SkiaSharp\SKFontStyleSlant $slant)
     * @method \SkiaSharp\SKTypeface FromStream(\SkiaSharp\SKStreamAsset $stream, int $index)
     * @method int CountGlyphs(string $str, \SkiaSharp\SKEncoding $encoding)
     * @method int CountGlyphs(array $str, \SkiaSharp\SKEncoding $encoding)
     * @method int CountGlyphs(array $str, \SkiaSharp\SKTextEncoding $encoding)
     * @method int CountGlyphs(\System\IntPtr $str, int $strLen, \SkiaSharp\SKEncoding $encoding)
     * @method int CountGlyphs(\System\IntPtr $str, int $strLen, \SkiaSharp\SKTextEncoding $encoding)
     * @method array GetGlyphs(string $text, \SkiaSharp\SKEncoding $encoding)
     * @method array GetGlyphs(array $text, \SkiaSharp\SKEncoding $encoding)
     * @method array GetGlyphs(\System\IntPtr $text, int $length, \SkiaSharp\SKEncoding $encoding)
     * @method array GetGlyphs(\System\IntPtr $text, int $length, \SkiaSharp\SKTextEncoding $encoding)
     * @method bool ContainsGlyphs(\System\IntPtr $text, int $length, \SkiaSharp\SKTextEncoding $encoding)
     * @method \SkiaSharp\SKFont ToFont(float $size, float $scaleX, float $skewX)
     */
    /**
     * Creates a new  which is the default, Normal typeface.
     * @return \SkiaSharp\SKTypeface
     */
    public static function CreateDefault() {}

    /**
     * Returns a new instance to a typeface that most closely matches the requested family name and style.
     * @param string $familyName The name of the font family. May be .
     * @return \SkiaSharp\SKTypeface Returns to the closest-matching typeface.
     */
    public static function FromFamilyName($familyName) {}

    /**
     * Return a new reference to the typeface that most closely matches the requested typeface and specified style
     * @param \SkiaSharp\SKTypeface $typeface The typeface to use for the family name.
     * @param \SkiaSharp\SKTypefaceStyle $style The style (normal, bold, italic) of the type face.
     * @return \SkiaSharp\SKTypeface Returns to the closest-matching typeface.
     */
    public static function FromTypeface($typeface, $style) {}

    /**
     * Returns a new typeface given a file.
     * @param string $path The path of the file.
     * @param int $index The font face index.
     * @return \SkiaSharp\SKTypeface Returns a new typeface, or  if the file does not exist, or is not a valid font file.
     */
    public static function FromFile($path, $index = null) {}

    /**
     * Returns a new typeface given a stream. Ownership of the stream is transferred, so the caller must not reference it again.
     * @param \System\IO\Stream $stream The input stream.
     * @param int $index The font face index.
     * @return \SkiaSharp\SKTypeface Returns a new typeface, or  if the file does not exist, or is not a valid font file.
     */
    public static function FromStream($stream, $index = null) {}

    /**
     * Returns a new typeface given data.
     * @param \SkiaSharp\SKData $data The input data.
     * @param int $index The font face index.
     * @return \SkiaSharp\SKTypeface Returns a new typeface, or  if the file does not exist, or is not a valid font file.
     */
    public static function FromData($data, $index = null) {}

    /**
     * Returns the list of table tags in the font.
     * @return array
     */
    public function GetTableTags() {}

    /**
     * Returns the size of the data for the specified tag.
     * @param int $tag The tag to retrieve.
     * @return int Returns the size of the data.
     */
    public function GetTableSize($tag) {}

    /**
     * Returns the contents of the table data for the specified tag.
     * @param int $tag The table tag to get the data for.
     * @return array Returns the contents, if it exists, otherwise throws.
     */
    public function GetTableData($tag) {}

    /**
     * Returns the contents of the table data for the specified tag.
     * @param int $tag The table tag to get the data for.
     * @param int $offset The offset of the data to fetch.
     * @param int $length The length of data to fetch.
     * @param \System\IntPtr $tableData The contents of the table data for the specified tag.
     * @return bool Returns true if the content exists, otherwise false.
     */
    public function TryGetTableData($tag, $offset, $length, $tableData) {}

    /**
     * Returns the number of glyphs in the string.
     * @param string $str The string containing characters.
     * @return int The number of number of continuous non-zero glyph IDs computed from the beginning of string.
     */
    public function CountGlyphs($str) {}

    /**
     * To be added.
     * @param int $codepoint To be added.
     * @return int To be added.
     */
    public function GetGlyph($codepoint) {}

    /**
     * Retrieve the corresponding glyph IDs of a string of characters.
     * @param string $text The string of characters.
     * @return array Returns the corresponding glyph IDs for each character.
     */
    public function GetGlyphs($text) {}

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
     * @return \SkiaSharp\SKFont To be added.
     */
    public function ToFont() {}

    /**
     * Returns a stream for the contents of the font data.
     * @return \SkiaSharp\SKStreamAsset Returns a stream for the contents of the font data, or  on failure.
     */
    public function OpenStream() {}

    /**
     * @return \System\IntPtr
     */
    public function get_Handle() {}

}
