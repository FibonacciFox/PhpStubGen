<?php
declare(strict_types=1);

namespace SixLabors\Fonts;

/**
 * Stub generated from .NET type SixLabors.Fonts.FontCollection
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides a collection of fonts.
 */
class FontCollection implements \SixLabors\Fonts\IFontCollection
{
    /**
     * @method \SixLabors\Fonts\FontFamily Install(\System\IO\Stream $fontStream)
     * @method \SixLabors\Fonts\FontFamily Install(string $path, \System\Globalization\CultureInfo $culture)
     * @method \SixLabors\Fonts\FontFamily Install(\System\IO\Stream $fontStream, \System\Globalization\CultureInfo $culture)
     * @method \SixLabors\Fonts\FontFamily Find(string $fontFamily, \System\Globalization\CultureInfo $culture)
     */
    /**
     * Installs a font from the specified path.
     * @param string $path The path.
     * @return \SixLabors\Fonts\FontFamily the description of the font just loaded.
     */
    public function Install($path) {}

    /**
     * @param string $fontFamily
     * @return \SixLabors\Fonts\FontFamily
     */
    public function Find($fontFamily) {}

}
