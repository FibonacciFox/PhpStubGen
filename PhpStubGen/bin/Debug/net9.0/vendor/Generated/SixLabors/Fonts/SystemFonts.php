<?php
declare(strict_types=1);

namespace SixLabors\Fonts;

/**
 * Stub generated from .NET type SixLabors.Fonts.SystemFonts
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides a collection of fonts.
 */
abstract class SystemFonts
{
    /**
     * @var \SixLabors\Fonts\IReadOnlyFontCollection
     * Gets the collection containing the globaly installled system fonts.
     */
    public static $Collection;

    /**
     * @method \SixLabors\Fonts\FontFamily Find(string $fontFamily, \System\Globalization\CultureInfo $culture)
     * @method \SixLabors\Fonts\Font CreateFont(string $fontFamily, float $size, \SixLabors\Fonts\FontStyle $style)
     */
    /**
     * Finds the specified font family from the system font store.
     * @param string $fontFamily The font family.
     * @return \SixLabors\Fonts\FontFamily The found family.
     */
    public static function Find($fontFamily) {}

    /**
     * Create a new instance of the  for the named font family with regular styling.
     * @param string $fontFamily The family.
     * @param float $size The size.
     * @return \SixLabors\Fonts\Font Returns instance of the  from the current collection.
     */
    public static function CreateFont($fontFamily, $size) {}

}
