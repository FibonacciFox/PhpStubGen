<?php
declare(strict_types=1);

namespace SixLabors\Fonts;

/**
 * Stub generated from .NET type SixLabors.Fonts.IReadOnlyFontCollection
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A readonly collection of fonts.
 */
interface IReadOnlyFontCollection
{
    /**
     * Finds the specified font family using the invariant culture font family name.
     * @param string $fontFamily The font family.
     * @return \SixLabors\Fonts\FontFamily The family if installed otherwise throws
     */
    public function Find($fontFamily);

    /**
     * @method \SixLabors\Fonts\FontFamily Find(string $fontFamily, \System\Globalization\CultureInfo $culture)
     */
}
