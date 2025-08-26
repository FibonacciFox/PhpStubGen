<?php
declare(strict_types=1);

namespace SixLabors\Fonts;

/**
 * Stub generated from .NET type SixLabors.Fonts.IGlyphRenderer
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A surface that can have a glyph renered to it as a series of actions.
 */
interface IGlyphRenderer
{
    /**
     * Begins the figure.
     * @return void
     */
    public function BeginFigure();

    /**
     * Sets a new start point to draw lines from
     * @param \System\Numerics\Vector2 $point The point.
     * @return void
     */
    public function MoveTo($point);

    /**
     * Draw a quadratic bezier curve connecting the previous point to .
     * @param \System\Numerics\Vector2 $secondControlPoint The second control point.
     * @param \System\Numerics\Vector2 $point The point.
     * @return void
     */
    public function QuadraticBezierTo($secondControlPoint, $point);

    /**
     * Draw a Cubics bezier curve connecting the previous point to .
     * @param \System\Numerics\Vector2 $secondControlPoint The second control point.
     * @param \System\Numerics\Vector2 $thirdControlPoint The third control point.
     * @param \System\Numerics\Vector2 $point The point.
     * @return void
     */
    public function CubicBezierTo($secondControlPoint, $thirdControlPoint, $point);

    /**
     * Draw a straight line connecting the previous point to .
     * @param \System\Numerics\Vector2 $point The point.
     * @return void
     */
    public function LineTo($point);

    /**
     * Ends the figure.
     * @return void
     */
    public function EndFigure();

    /**
     * Ends the glyph.
     * @return void
     */
    public function EndGlyph();

    /**
     * Begins the glyph.
     * @param \SixLabors\Fonts\FontRectangle $bounds The bounds the glyph will be rendered at and at what size.
     * @param \SixLabors\Fonts\GlyphRendererParameters $paramaters The set of paramaters that uniquely represents a version of a glyph in at particular font size, font family, font style and DPI.
     * @return bool Returns true if the glyph should be rendered othersie it returns false.
     */
    public function BeginGlyph($bounds, $paramaters);

    /**
     * Called once all glyphs have completed rendering
     * @return void
     */
    public function EndText();

    /**
     * Called before any glyphs have been rendered.
     * @param \SixLabors\Fonts\FontRectangle $bounds The bounds the text will be rendered at and at whats size.
     * @return void
     */
    public function BeginText($bounds);

}
