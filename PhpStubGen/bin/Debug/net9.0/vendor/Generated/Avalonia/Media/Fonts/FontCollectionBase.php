<?php
declare(strict_types=1);

namespace Avalonia\Media\Fonts;

/**
 * Stub generated from .NET type Avalonia.Media.Fonts.FontCollectionBase
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class FontCollectionBase implements \Avalonia\Media\Fonts\IFontCollection
{
    /**
     * @var \System\Uri
     */
    public $Key;

    /**
     * @var int
     */
    public $Count;

    /**
     * @param \Avalonia\Platform\IFontManagerImpl $fontManager
     * @return void
     */
    public function Initialize($fontManager) {}

    /**
     * @return \System\Uri
     */
    public function get_Key() {}

}
