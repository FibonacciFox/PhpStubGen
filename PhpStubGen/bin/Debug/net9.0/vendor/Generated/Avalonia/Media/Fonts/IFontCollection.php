<?php
declare(strict_types=1);

namespace Avalonia\Media\Fonts;

/**
 * Stub generated from .NET type Avalonia.Media.Fonts.IFontCollection
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface IFontCollection extends \System\IDisposable
{
    /**
     * @property \System\Uri $Key Get the font collection's key.
     */
    /**
     * Initializes the font collection.
     * @param \Avalonia\Platform\IFontManagerImpl $fontManager The font manager the collection is registered with.
     * @return void
     */
    public function Initialize($fontManager);

}
