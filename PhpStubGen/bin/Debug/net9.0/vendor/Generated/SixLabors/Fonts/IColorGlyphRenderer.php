<?php
declare(strict_types=1);

namespace SixLabors\Fonts;

/**
 * Stub generated from .NET type SixLabors.Fonts.IColorGlyphRenderer
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A surface that can have a glyph rendered to it as a series of actions, where the engine support colored glyphs (emoji).
 */
interface IColorGlyphRenderer extends \SixLabors\Fonts\IGlyphRenderer
{
    /**
     * Sets the color to use for the current glyph.
     * @param \SixLabors\Fonts\GlyphColor $color The color to override the renders brush with.
     * @return void
     */
    public function SetColor($color);

}
