<?php
declare(strict_types=1);

namespace SixLabors\Fonts;

/**
 * Stub generated from .NET type SixLabors.Fonts.IReadonlyFontCollectionExtensions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A readonly collection of fonts.
 */
abstract class IReadonlyFontCollectionExtensions
{
    /**
     * @method \SixLabors\Fonts\Font CreateFont(\SixLabors\Fonts\IReadOnlyFontCollection $collection, string $fontFamily, float $size, \SixLabors\Fonts\FontStyle $style)
     * @method \SixLabors\Fonts\Font CreateFont(\SixLabors\Fonts\IReadOnlyFontCollection $collection, string $fontFamily, \System\Globalization\CultureInfo $culture, float $size, \SixLabors\Fonts\FontStyle $style)
     * @method \SixLabors\Fonts\Font CreateFont(\SixLabors\Fonts\IReadOnlyFontCollection $collection, string $fontFamily, \System\Globalization\CultureInfo $culture, float $size)
     */
    /**
     * Create a new instance of the  for the named font family with regular styling.
     * @param \SixLabors\Fonts\IReadOnlyFontCollection $collection The the ont collection to retrieve the font family from.
     * @param string $fontFamily The family.
     * @param float $size The size.
     * @return \SixLabors\Fonts\Font The font for the representing the configured options.
     */
    public static function CreateFont($collection, $fontFamily, $size) {}

}
