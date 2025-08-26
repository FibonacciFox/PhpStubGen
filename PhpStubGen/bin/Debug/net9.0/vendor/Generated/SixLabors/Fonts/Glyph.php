<?php
declare(strict_types=1);

namespace SixLabors\Fonts;

/**
 * Stub generated from .NET type SixLabors.Fonts.Glyph
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A glyph from a particular font face.
 */
class Glyph extends \System\ValueType
{
    /**
     * @var \SixLabors\Fonts\GlyphInstance
     * Gets the glyph instance.
     */
    public $Instance;

    /**
     * Calculates the bounding box
     * @param \System\Numerics\Vector2 $location location to calualte from.
     * @param \System\Numerics\Vector2 $dpi dpi to calualtes in relation to
     * @return \SixLabors\Fonts\FontRectangle The bounding box
     */
    public function BoundingBox($location, $dpi) {}

}
