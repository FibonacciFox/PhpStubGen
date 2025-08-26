<?php
declare(strict_types=1);

namespace Avalonia\Media;

/**
 * Stub generated from .NET type Avalonia.Media.ImmediateDrawingContext
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class ImmediateDrawingContext implements \System\IDisposable, \Avalonia\Platform\IOptionalFeatureProvider
{
    /**
     * @var \Avalonia\Platform\IDrawingContextImpl
     */
    public $PlatformImpl;

    /**
     * @var \Avalonia\Matrix
     * Gets the current transform of the drawing context.
     */
    public $CurrentTransform;

    /**
     * @method void DrawBitmap(\Avalonia\Media\Imaging\Bitmap $source, \Avalonia\Rect $sourceRect, \Avalonia\Rect $destRect)
     * @method void DrawRectangle(\Avalonia\Media\IImmutableBrush $brush, \Avalonia\Media\Immutable\ImmutablePen $pen, \Avalonia\Rect $rect, float $radiusX, float $radiusY, \Avalonia\Media\BoxShadows $boxShadows)
     * @method \Avalonia\Media\ImmediateDrawingContext\PushedState PushClip(\Avalonia\Rect $clip)
     */
    /**
     * Draws an bitmap.
     * @param \Avalonia\Media\Imaging\Bitmap $source The bitmap.
     * @param \Avalonia\Rect $rect The rect in the output to draw to.
     * @return void
     */
    public function DrawBitmap($source, $rect) {}

    /**
     * Draws a line.
     * @param \Avalonia\Media\Immutable\ImmutablePen $pen The stroke pen.
     * @param \Avalonia\Point $p1 The first point of the line.
     * @param \Avalonia\Point $p2 The second point of the line.
     * @return void
     */
    public function DrawLine($pen, $p1, $p2) {}

    /**
     * Draws the outline of a rectangle.
     * @param \Avalonia\Media\Immutable\ImmutablePen $pen The pen.
     * @param \Avalonia\Rect $rect The rectangle bounds.
     * @param float $cornerRadius The corner radius.
     * @return void
     */
    public function DrawRectangle($pen, $rect, $cornerRadius = null) {}

    /**
     * Draws an ellipse with the specified Brush and Pen.
     * @param \Avalonia\Media\IImmutableBrush $brush The brush used to fill the ellipse, or null for no fill.
     * @param \Avalonia\Media\Immutable\ImmutablePen $pen The pen used to stroke the ellipse, or null for no stroke.
     * @param \Avalonia\Point $center The location of the center of the ellipse.
     * @param float $radiusX The horizontal radius of the ellipse.
     * @param float $radiusY The vertical radius of the ellipse.
     * @return void
     */
    public function DrawEllipse($brush, $pen, $center, $radiusX, $radiusY) {}

    /**
     * Draws a glyph run.
     * @param \Avalonia\Media\IImmutableBrush $foreground The foreground brush.
     * @param \Avalonia\Media\IImmutableGlyphRunReference $glyphRun The glyph run.
     * @return void
     */
    public function DrawGlyphRun($foreground, $glyphRun) {}

    /**
     * Draws a filled rectangle.
     * @param \Avalonia\Media\IImmutableBrush $brush The brush.
     * @param \Avalonia\Rect $rect The rectangle bounds.
     * @param float $cornerRadius The corner radius.
     * @return void
     */
    public function FillRectangle($brush, $rect, $cornerRadius = null) {}

    /**
     * @param \Avalonia\RoundedRect $clip
     * @return \Avalonia\Media\ImmediateDrawingContext\PushedState
     */
    public function PushClip($clip) {}

    /**
     * Pushes an opacity value.
     * @param float $opacity The opacity.
     * @param \Avalonia\Rect $bounds The bounds.
     * @return \Avalonia\Media\ImmediateDrawingContext\PushedState A disposable used to undo the opacity.
     */
    public function PushOpacity($opacity, $bounds) {}

    /**
     * Pushes an opacity mask.
     * @param \Avalonia\Media\IImmutableBrush $mask The opacity mask.
     * @param \Avalonia\Rect $bounds The size of the brush's target area. TODO: Are we sure this is needed?
     * @return \Avalonia\Media\ImmediateDrawingContext\PushedState A disposable to undo the opacity mask.
     */
    public function PushOpacityMask($mask, $bounds) {}

    /**
     * Pushes a matrix post-transformation.
     * @param \Avalonia\Matrix $matrix The matrix
     * @return \Avalonia\Media\ImmediateDrawingContext\PushedState A disposable used to undo the transformation.
     */
    public function PushPostTransform($matrix) {}

    /**
     * Pushes a matrix pre-transformation.
     * @param \Avalonia\Matrix $matrix The matrix
     * @return \Avalonia\Media\ImmediateDrawingContext\PushedState A disposable used to undo the transformation.
     */
    public function PushPreTransform($matrix) {}

    /**
     * Sets the current matrix transformation.
     * @param \Avalonia\Matrix $matrix The matrix
     * @return \Avalonia\Media\ImmediateDrawingContext\PushedState A disposable used to undo the transformation.
     */
    public function PushSetTransform($matrix) {}

    /**
     * Pushes a new transform context.
     * @return \Avalonia\Media\ImmediateDrawingContext\PushedState A disposable used to undo the transformation.
     */
    public function PushTransformContainer() {}

    /**
     * Disposes of any resources held by the .
     * @return void
     */
    public function Dispose() {}

    /**
     * @param \System\Type $type
     * @return \System\Object
     */
    public function TryGetFeature($type) {}

}
