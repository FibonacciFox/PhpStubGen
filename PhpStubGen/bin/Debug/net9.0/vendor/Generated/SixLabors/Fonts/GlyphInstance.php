<?php
declare(strict_types=1);

namespace SixLabors\Fonts;

/**
 * Stub generated from .NET type SixLabors.Fonts.GlyphInstance
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A glyph from a particular font face.
 */
class GlyphInstance
{
    /**
     * @var int
     * Gets the width of the advance.
     */
    public $AdvanceWidth;

    /**
     * @var float
     * Gets the height.
     */
    public $Height;

    /**
     * @var \SixLabors\Fonts\GlyphType
     * Gets a value indicating the type of glyph instance this is.
     */
    public $GlyphType;

    /**
     * @var int
     * Gets the size of the EM
     */
    public $SizeOfEm;

    /**
     * @var array
     * Gets the points defining the shape of this glyph
     */
    public $ControlPoints;

    /**
     * @var array
     * Gets wether or not the corresponding control point is on a curve
     */
    public $OnCurves;

    /**
     * @var array
     * Gets the end points
     */
    public $EndPoints;

    /**
     * @var int
     * Gets the distance from the bounding box start
     */
    public $LeftSideBearing;

    /**
     * @var float
     * Gets the scale factor that is applied to the glyph
     */
    public $ScaleFactor;

    /**
     * Renders the glyph to the render surface in font units relative to a bottom left origin at (0,0)
     * @param \SixLabors\Fonts\IGlyphRenderer $surface The surface.
     * @param float $pointSize Size of the point.
     * @param \System\Numerics\Vector2 $location The location.
     * @param \System\Numerics\Vector2 $dpi The dpi.
     * @param float $lineHeight The lineHeight the current glyph was draw agains to offset topLeft while calling out to IGlyphRenderer.
     * @return void
     */
    public function RenderTo($surface, $pointSize, $location, $dpi, $lineHeight) {}

}
