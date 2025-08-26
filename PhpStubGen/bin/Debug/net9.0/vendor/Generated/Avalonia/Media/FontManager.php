<?php
declare(strict_types=1);

namespace Avalonia\Media;

/**
 * Stub generated from .NET type Avalonia.Media.FontManager
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The font manager is used to query the system's installed fonts and is responsible for caching loaded fonts. It is also responsible for the font fallback.
 */
class FontManager
{
    /**
     * @var \Avalonia\Media\FontManager
     * Get the current font manager instance.
     */
    public static $Current;

    /**
     * @var \Avalonia\Media\FontFamily
     * Gets the system's default font family.
     */
    public $DefaultFontFamily;

    /**
     * @var \Avalonia\Media\Fonts\IFontCollection
     * Get all system fonts.
     */
    public $SystemFonts;

    /**
     * Add a font collection to the manager.
     * @param \Avalonia\Media\Fonts\IFontCollection $fontCollection The font collection.
     * @return void
     */
    public function AddFontCollection($fontCollection) {}

    /**
     * Removes the font collection that corresponds to specified key.
     * @param \System\Uri $key The font collection's key.
     * @return void
     */
    public function RemoveFontCollection($key) {}

}
