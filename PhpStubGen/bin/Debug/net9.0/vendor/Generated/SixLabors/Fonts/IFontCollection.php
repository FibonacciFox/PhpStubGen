<?php
declare(strict_types=1);

namespace SixLabors\Fonts;

/**
 * Stub generated from .NET type SixLabors.Fonts.IFontCollection
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A readable and writable collection of fonts.
 */
interface IFontCollection extends \SixLabors\Fonts\IReadOnlyFontCollection
{
    /**
     * Installs the specified font stream.
     * @param \System\IO\Stream $fontStream The font stream.
     * @return \SixLabors\Fonts\FontFamily the description of the font just loaded.
     */
    public function Install($fontStream);

}
