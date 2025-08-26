<?php
declare(strict_types=1);

namespace SixLabors\Fonts;

/**
 * Stub generated from .NET type SixLabors.Fonts.FontDescription
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * provide metadata about a font.
 */
class FontDescription
{
    /**
     * @var \SixLabors\Fonts\FontStyle
     * Gets the style.
     */
    public $Style;

    /**
     * @var string
     * Gets the name of the font in the invariant culture.
     */
    public $FontNameInvariantCulture;

    /**
     * @var string
     * Gets the name of the font family in the invariant culture.
     */
    public $FontFamilyInvariantCulture;

    /**
     * @var string
     * Gets the font sub family in the invariant culture.
     */
    public $FontSubFamilyNameInvariantCulture;

    /**
     * @method \SixLabors\Fonts\FontDescription LoadDescription(\System\IO\Stream $stream)
     * @method array LoadFontCollectionDescriptions(\System\IO\Stream $stream)
     */
    /**
     * Gets the name of the font.
     * @param \System\Globalization\CultureInfo $culture The culture to load metadata in.
     * @return string The font name
     */
    public function FontName($culture) {}

    /**
     * Gets the name of the font family .
     * @param \System\Globalization\CultureInfo $culture The culture to load metadata in.
     * @return string The font family name
     */
    public function FontFamily($culture) {}

    /**
     * Gets the font sub family.
     * @param \System\Globalization\CultureInfo $culture The culture to load metadata in.
     * @return string The font sub family name
     */
    public function FontSubFamilyName($culture) {}

    /**
     * Reads a  from the specified stream.
     * @param string $path The file path.
     * @return \SixLabors\Fonts\FontDescription a .
     */
    public static function LoadDescription($path) {}

    /**
     * Reads all the s from the file at the specified path (typically a .ttc file like simsun.ttc).
     * @param string $path The file path.
     * @return array a .
     */
    public static function LoadFontCollectionDescriptions($path) {}

}
