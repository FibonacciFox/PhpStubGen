<?php
declare(strict_types=1);

namespace SixLabors\Fonts;

/**
 * Stub generated from .NET type SixLabors.Fonts.TextMeasurer
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Encapulated logic for laying out and measuring text.
 */
abstract class TextMeasurer
{
    /**
     * Measures the text.
     * @param string $text The text.
     * @param \SixLabors\Fonts\RendererOptions $options The style.
     * @return \SixLabors\Fonts\FontRectangle The size of the text if it was to be rendered.
     */
    public static function Measure($text, $options) {}

    /**
     * Measures the text.
     * @param string $text The text.
     * @param \SixLabors\Fonts\RendererOptions $options The style.
     * @return \SixLabors\Fonts\FontRectangle The size of the text if it was to be rendered.
     */
    public static function MeasureBounds($text, $options) {}

}
