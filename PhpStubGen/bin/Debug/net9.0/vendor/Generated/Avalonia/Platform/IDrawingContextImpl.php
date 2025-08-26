<?php
declare(strict_types=1);

namespace Avalonia\Platform;

/**
 * Stub generated from .NET type Avalonia.Platform.IDrawingContextImpl
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines the interface through which drawing occurs.
 */
interface IDrawingContextImpl extends \System\IDisposable
{
    /**
     * @property \Avalonia\Matrix $Transform Gets or sets the current transform of the drawing context.
     */
    /**
     * Clears the render target to the specified color.
     * @param \Avalonia\Media\Color $color The color.
     * @return void
     */
    public function Clear($color);

    /**
     * Draws a bitmap image.
     * @param \Avalonia\Platform\IBitmapImpl $source The bitmap image.
     * @param float $opacity The opacity to draw with.
     * @param \Avalonia\Rect $sourceRect The rect in the image to draw.
     * @param \Avalonia\Rect $destRect The rect in the output to draw to.
     * @return void
     */
    public function DrawBitmap($source, $opacity, $sourceRect, $destRect);

    /**
     * Draws a line.
     * @param \Avalonia\Media\IPen $pen The stroke pen.
     * @param \Avalonia\Point $p1 The first point of the line.
     * @param \Avalonia\Point $p2 The second point of the line.
     * @return void
     */
    public function DrawLine($pen, $p1, $p2);

    /**
     * Draws a geometry.
     * @param \Avalonia\Media\IBrush $brush The fill brush.
     * @param \Avalonia\Media\IPen $pen The stroke pen.
     * @param \Avalonia\Platform\IGeometryImpl $geometry The geometry.
     * @return void
     */
    public function DrawGeometry($brush, $pen, $geometry);

    /**
     * Draws a rectangle with the specified Brush and Pen.
     * @param \Avalonia\Media\IBrush $brush The brush used to fill the rectangle, or null for no fill.
     * @param \Avalonia\Media\IPen $pen The pen used to stroke the rectangle, or null for no stroke.
     * @param \Avalonia\RoundedRect $rect The rectangle bounds.
     * @param \Avalonia\Media\BoxShadows $boxShadows Box shadow effect parameters
     * @return void
     */
    public function DrawRectangle($brush, $pen, $rect, $boxShadows = null);

    /**
     * Draws the specified region with the specified Brush and Pen.
     * @param \Avalonia\Media\IBrush $brush The brush used to fill the rectangle, or null for no fill.
     * @param \Avalonia\Media\IPen $pen The pen used to stroke the rectangle, or null for no stroke.
     * @param \Avalonia\Platform\IPlatformRenderInterfaceRegion $region The region to draw.
     * @return void
     */
    public function DrawRegion($brush, $pen, $region);

    /**
     * Draws an ellipse with the specified Brush and Pen.
     * @param \Avalonia\Media\IBrush $brush The brush used to fill the ellipse, or null for no fill.
     * @param \Avalonia\Media\IPen $pen The pen used to stroke the ellipse, or null for no stroke.
     * @param \Avalonia\Rect $rect The ellipse bounds.
     * @return void
     */
    public function DrawEllipse($brush, $pen, $rect);

    /**
     * Draws a glyph run.
     * @param \Avalonia\Media\IBrush $foreground The foreground.
     * @param \Avalonia\Platform\IGlyphRunImpl $glyphRun The glyph run.
     * @return void
     */
    public function DrawGlyphRun($foreground, $glyphRun);

    /**
     * Creates a new  that can be used as a render layer for the current render target.
     * @param \Avalonia\PixelSize $size The size of the layer in DIPs.
     * @return \Avalonia\Platform\IDrawingContextLayerImpl An
     */
    public function CreateLayer($size);

    /**
     * Pushes a clip rectangle.
     * @param \Avalonia\Rect $clip The clip rectangle.
     * @return void
     */
    public function PushClip($clip);

    /**
     * Pops the latest pushed clip rectangle.
     * @return void
     */
    public function PopClip();

    /**
     * Enforces rendering to happen on an intermediate surface
     * @param \Avalonia\Rect $bounds
     * @return void
     */
    public function PushLayer($bounds);

    /**
     * Pops the latest pushed intermediate surface layer.
     * @return void
     */
    public function PopLayer();

    /**
     * Pops the latest pushed opacity value.
     * @return void
     */
    public function PopOpacity();

    /**
     * Pushes an opacity mask.
     * @param \Avalonia\Media\IBrush $mask
     * @param \Avalonia\Rect $bounds
     * @return void
     */
    public function PushOpacityMask($mask, $bounds);

    /**
     * Pops the latest pushed opacity mask.
     * @return void
     */
    public function PopOpacityMask();

    /**
     * Pushes a clip geometry.
     * @param \Avalonia\Platform\IGeometryImpl $clip The clip geometry.
     * @return void
     */
    public function PushGeometryClip($clip);

    /**
     * Pops the latest pushed geometry clip.
     * @return void
     */
    public function PopGeometryClip();

    /**
     * Pushes render options.
     * @param \Avalonia\Media\RenderOptions $renderOptions The render options.
     * @return void
     */
    public function PushRenderOptions($renderOptions);

    /**
     * Pops the latest render options.
     * @return void
     */
    public function PopRenderOptions();

    /**
     * Attempts to get an optional feature from the drawing context implementation.
     * @param \System\Type $t
     * @return \System\Object
     */
    public function GetFeature($t);

    /**
     * @method void DrawBitmap(\Avalonia\Platform\IBitmapImpl $source, \Avalonia\Media\IBrush $opacityMask, \Avalonia\Rect $opacityMaskRect, \Avalonia\Rect $destRect)
     * @method void PushClip(\Avalonia\RoundedRect $clip)
     * @method void PushClip(\Avalonia\Platform\IPlatformRenderInterfaceRegion $region)
     */
}
