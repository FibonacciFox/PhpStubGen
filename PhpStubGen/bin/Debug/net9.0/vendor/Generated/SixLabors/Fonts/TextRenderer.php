<?php
declare(strict_types=1);

namespace SixLabors\Fonts;

/**
 * Stub generated from .NET type SixLabors.Fonts.TextRenderer
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Encapulated logic for laying out and then rendering text to a  surface.
 */
class TextRenderer
{
    /**
     * Renders the text to the .
     * @param \SixLabors\Fonts\IGlyphRenderer $renderer The target renderer.
     * @param string $text The text.
     * @param \SixLabors\Fonts\RendererOptions $options The style.
     * @return void
     */
    public static function RenderTextTo($renderer, $text, $options) {}

    /**
     * Renders the text.
     * @param string $text The text.
     * @param \SixLabors\Fonts\RendererOptions $options The style.
     * @return void
     */
    public function RenderText($text, $options) {}

}
