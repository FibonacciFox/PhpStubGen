<?php
declare(strict_types=1);

namespace SkiaSharp;

/**
 * Stub generated from .NET type SkiaSharp.SKFontManager
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Manages a collection of fonts.
 */
class SKFontManager extends \SkiaSharp\SKObject implements \SkiaSharp\ISKReferenceCounted
{
    /**
     * @var \SkiaSharp\SKFontManager
     * Gets the default font manager.
     */
    public static $Default;

    /**
     * @var int
     * Gets the number of font families available.
     */
    public $FontFamilyCount;

    /**
     * @method \SkiaSharp\SKFontStyleSet GetFontStyles(string $familyName)
     * @method \SkiaSharp\SKTypeface MatchFamily(string $familyName, \SkiaSharp\SKFontStyle $style)
     * @method \SkiaSharp\SKTypeface CreateTypeface(\System\IO\Stream $stream, int $index)
     * @method \SkiaSharp\SKTypeface CreateTypeface(\SkiaSharp\SKStreamAsset $stream, int $index)
     * @method \SkiaSharp\SKTypeface CreateTypeface(\SkiaSharp\SKData $data, int $index)
     * @method \SkiaSharp\SKTypeface MatchCharacter(int $character)
     * @method \SkiaSharp\SKTypeface MatchCharacter(string $familyName, \System\Char $character)
     * @method \SkiaSharp\SKTypeface MatchCharacter(string $familyName, int $character)
     * @method \SkiaSharp\SKTypeface MatchCharacter(string $familyName, array $bcp47, \System\Char $character)
     * @method \SkiaSharp\SKTypeface MatchCharacter(string $familyName, array $bcp47, int $character)
     * @method \SkiaSharp\SKTypeface MatchCharacter(string $familyName, \SkiaSharp\SKFontStyleWeight $weight, \SkiaSharp\SKFontStyleWidth $width, \SkiaSharp\SKFontStyleSlant $slant, array $bcp47, \System\Char $character)
     * @method \SkiaSharp\SKTypeface MatchCharacter(string $familyName, \SkiaSharp\SKFontStyleWeight $weight, \SkiaSharp\SKFontStyleWidth $width, \SkiaSharp\SKFontStyleSlant $slant, array $bcp47, int $character)
     * @method \SkiaSharp\SKTypeface MatchCharacter(string $familyName, int $weight, int $width, \SkiaSharp\SKFontStyleSlant $slant, array $bcp47, int $character)
     * @method \SkiaSharp\SKTypeface MatchCharacter(string $familyName, \SkiaSharp\SKFontStyle $style, array $bcp47, int $character)
     */
    /**
     * Returns the font family name for the specified index.
     * @param int $index The index of the font family name to retrieve.
     * @return string Returns the font family name.
     */
    public function GetFamilyName($index) {}

    /**
     * Returns all the font family names loaded by this font manager.
     * @return array Returns an array of all the font family names loaded by this font manager.
     */
    public function GetFontFamilies() {}

    /**
     * Returns the font style set for the specified index.
     * @param int $index The index of the font style set to retrieve.
     * @return \SkiaSharp\SKFontStyleSet Returns the font style set.
     */
    public function GetFontStyles($index) {}

    /**
     * To be added.
     * @param string $familyName To be added.
     * @return \SkiaSharp\SKTypeface To be added.
     */
    public function MatchFamily($familyName) {}

    /**
     * Find the closest matching typeface to the specified typeface and style.
     * @param \SkiaSharp\SKTypeface $face The typeface to use when searching.
     * @param \SkiaSharp\SKFontStyle $style The font style to use when searching.
     * @return \SkiaSharp\SKTypeface Returns the  that contains the given typeface and style, or the default font if no matching font was found.
     */
    public function MatchTypeface($face, $style) {}

    /**
     * Creates a new  from the specified file path.
     * @param string $path The path to the typeface.
     * @param int $index The TTC index.
     * @return \SkiaSharp\SKTypeface Returns the new , or  if the file does not exist or the contents are not recognized.
     */
    public function CreateTypeface($path, $index = null) {}

    /**
     * Use the system fallback to find a typeface for the given character.
     * @param \System\Char $character The character to find a typeface for.
     * @return \SkiaSharp\SKTypeface Returns the  that contains the given character, or  if none was found.
     */
    public function MatchCharacter($character) {}

    /**
     * Creates a new, default font manager.
     * @return \SkiaSharp\SKFontManager Returns the new font manager.
     */
    public static function CreateDefault() {}

    /**
     * @return \System\IntPtr
     */
    public function get_Handle() {}

}
