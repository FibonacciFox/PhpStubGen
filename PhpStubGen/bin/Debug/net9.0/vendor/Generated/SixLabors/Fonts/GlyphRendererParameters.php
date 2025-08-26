<?php
declare(strict_types=1);

namespace SixLabors\Fonts;

/**
 * Stub generated from .NET type SixLabors.Fonts.GlyphRendererParameters
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The combined set of properties that uniquely identify the glyph that is to be rendered at a particular size and dpi.
 */
class GlyphRendererParameters extends \System\ValueType
{
    /**
     * @var string
     * Gets the name of the Font this glyph belongs to.
     */
    public $Font;

    /**
     * @var \SixLabors\Fonts\GlyphColor
     * Gets the type of this glyph.
     */
    public $GlyphColor;

    /**
     * @var \SixLabors\Fonts\GlyphType
     * Gets the type of this glyph.
     */
    public $GlyphType;

    /**
     * @var \SixLabors\Fonts\FontStyle
     * Gets the style of the Font this glyph belongs to.
     */
    public $FontStyle;

    /**
     * @var int
     * Gets the index of the glyph.
     */
    public $GlyphIndex;

    /**
     * @var float
     * Gets the rendered point size.
     */
    public $PointSize;

    /**
     * @var float
     * Gets the dpi along the X axis we are rendering at.
     */
    public $DpiX;

    /**
     * @var float
     * Gets the dpi along the Y axis we are rendering at.
     */
    public $DpiY;

    /**
     * @method bool Equals(\System\Object $obj)
     */
    /**
     * @param \SixLabors\Fonts\GlyphRendererParameters $other
     * @return bool
     */
    public function Equals($other) {}

    /**
     * @return int
     */
    public function GetHashCode() {}

}
