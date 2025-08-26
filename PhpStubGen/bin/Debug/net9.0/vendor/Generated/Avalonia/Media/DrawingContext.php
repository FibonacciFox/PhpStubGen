<?php
declare(strict_types=1);

namespace Avalonia\Media;

/**
 * Stub generated from .NET type Avalonia.Media.DrawingContext
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class DrawingContext implements \System\IDisposable
{
    /**
     * @method void DrawImage(\Avalonia\Media\IImage $source, \Avalonia\Rect $sourceRect, \Avalonia\Rect $destRect)
     * @method void DrawGeometry(\Avalonia\Media\IBrush $brush, \Avalonia\Media\IPen $pen, \Avalonia\Platform\IGeometryImpl $geometry)
     * @method void DrawRectangle(\Avalonia\Media\IBrush $brush, \Avalonia\Media\IPen $pen, \Avalonia\Rect $rect, float $radiusX, float $radiusY, \Avalonia\Media\BoxShadows $boxShadows)
     * @method void DrawRectangle(\Avalonia\Media\IBrush $brush, \Avalonia\Media\IPen $pen, \Avalonia\RoundedRect $rrect, \Avalonia\Media\BoxShadows $boxShadows)
     * @method void DrawEllipse(\Avalonia\Media\IBrush $brush, \Avalonia\Media\IPen $pen, \Avalonia\Point $center, float $radiusX, float $radiusY)
     * @method \Avalonia\Media\DrawingContext\PushedState PushClip(\Avalonia\Rect $clip)
     */
    /**
     * @return void
     */
    public function Dispose() {}

    /**
     * Draws an image.
     * @param \Avalonia\Media\IImage $source The image.
     * @param \Avalonia\Rect $rect The rect in the output to draw to.
     * @return void
     */
    public function DrawImage($source, $rect) {}

    /**
     * Draws a line.
     * @param \Avalonia\Media\IPen $pen The stroke pen.
     * @param \Avalonia\Point $p1 The first point of the line.
     * @param \Avalonia\Point $p2 The second point of the line.
     * @return void
     */
    public function DrawLine($pen, $p1, $p2) {}

    /**
     * Draws a geometry.
     * @param \Avalonia\Media\IBrush $brush The fill brush.
     * @param \Avalonia\Media\IPen $pen The stroke pen.
     * @param \Avalonia\Media\Geometry $geometry The geometry.
     * @return void
     */
    public function DrawGeometry($brush, $pen, $geometry) {}

    /**
     * Draws the outline of a rectangle.
     * @param \Avalonia\Media\IPen $pen The pen.
     * @param \Avalonia\Rect $rect The rectangle bounds.
     * @param float $cornerRadius The corner radius.
     * @return void
     */
    public function DrawRectangle($pen, $rect, $cornerRadius = null) {}

    /**
     * Draws a filled rectangle.
     * @param \Avalonia\Media\IBrush $brush The brush.
     * @param \Avalonia\Rect $rect The rectangle bounds.
     * @param float $cornerRadius The corner radius.
     * @return void
     */
    public function FillRectangle($brush, $rect, $cornerRadius = null) {}

    /**
     * Draws an ellipse with the specified Brush and Pen.
     * @param \Avalonia\Media\IBrush $brush The brush used to fill the ellipse, or null for no fill.
     * @param \Avalonia\Media\IPen $pen The pen used to stroke the ellipse, or null for no stroke.
     * @param \Avalonia\Rect $rect The bounding rect.
     * @return void
     */
    public function DrawEllipse($brush, $pen, $rect) {}

    /**
     * Draws a custom drawing operation
     * @param \Avalonia\Rendering\SceneGraph\ICustomDrawOperation $custom custom operation
     * @return void
     */
    public function Custom($custom) {}

    /**
     * Draws text.
     * @param \Avalonia\Media\FormattedText $text The text.
     * @param \Avalonia\Point $origin The upper-left corner of the text.
     * @return void
     */
    public function DrawText($text, $origin) {}

    /**
     * Draws a glyph run.
     * @param \Avalonia\Media\IBrush $foreground The foreground brush.
     * @param \Avalonia\Media\GlyphRun $glyphRun The glyph run.
     * @return void
     */
    public function DrawGlyphRun($foreground, $glyphRun) {}

    /**
     * Pushes a clip rectangle.
     * @param \Avalonia\RoundedRect $clip The clip rectangle.
     * @return \Avalonia\Media\DrawingContext\PushedState A disposable used to undo the clip rectangle.
     */
    public function PushClip($clip) {}

    /**
     * Pushes a clip geometry.
     * @param \Avalonia\Media\Geometry $clip The clip geometry.
     * @return \Avalonia\Media\DrawingContext\PushedState A disposable used to undo the clip geometry.
     */
    public function PushGeometryClip($clip) {}

    /**
     * Pushes an opacity value.
     * @param float $opacity The opacity.
     * @return \Avalonia\Media\DrawingContext\PushedState A disposable used to undo the opacity.
     */
    public function PushOpacity($opacity) {}

    /**
     * Pushes an opacity mask.
     * @param \Avalonia\Media\IBrush $mask The opacity mask.
     * @param \Avalonia\Rect $bounds The size of the brush's target area. TODO: Are we sure this is needed?
     * @return \Avalonia\Media\DrawingContext\PushedState A disposable to undo the opacity mask.
     */
    public function PushOpacityMask($mask, $bounds) {}

    /**
     * Pushes a matrix transformation.
     * @param \Avalonia\Matrix $matrix The matrix
     * @return \Avalonia\Media\DrawingContext\PushedState A disposable used to undo the transformation.
     */
    public function PushTransform($matrix) {}

    /**
     * Pushes render options.
     * @param \Avalonia\Media\RenderOptions $renderOptions The render options.
     * @return \Avalonia\Media\DrawingContext\PushedState A disposable to undo the render options.
     */
    public function PushRenderOptions($renderOptions) {}

    /**
     * @param \Avalonia\Matrix $matrix
     * @return \Avalonia\Media\DrawingContext\PushedState
     */
    public function PushPreTransform($matrix) {}

    /**
     * @param \Avalonia\Matrix $matrix
     * @return \Avalonia\Media\DrawingContext\PushedState
     */
    public function PushPostTransform($matrix) {}

    /**
     * @return \Avalonia\Media\DrawingContext\PushedState
     */
    public function PushTransformContainer() {}

}
