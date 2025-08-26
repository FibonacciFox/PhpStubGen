<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Drawing;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Drawing.TextBuilder
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Text drawing extensions for a PathBuilder
 */
abstract class TextBuilder
{
    /**
     * @method \SixLabors\ImageSharp\Drawing\IPathCollection GenerateGlyphs(string $text, \SixLabors\ImageSharp\PointF $location, \SixLabors\Fonts\RendererOptions $style)
     * @method \SixLabors\ImageSharp\Drawing\IPathCollection GenerateGlyphs(string $text, \SixLabors\ImageSharp\Drawing\IPath $path, \SixLabors\Fonts\RendererOptions $style)
     */
    /**
     * Generates the shapes corresponding the glyphs described by the font and with the settings withing the FontSpan
     * @param string $text The text to generate glyphs for
     * @param \SixLabors\Fonts\RendererOptions $style The style and settings to use while rendering the glyphs
     * @return \SixLabors\ImageSharp\Drawing\IPathCollection The
     */
    public static function GenerateGlyphs($text, $style) {}

}
