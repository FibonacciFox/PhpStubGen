<?php
declare(strict_types=1);

namespace SkiaSharp;

/**
 * Stub generated from .NET type SkiaSharp.SKCanvas
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Encapsulates all of the state about drawing into a device (bitmap or surface).
 */
class SKCanvas extends \SkiaSharp\SKObject
{
    /**
     * @var \SkiaSharp\SKRect
     * Gets the bounds of the current clip (in local coordinates).
     */
    public $LocalClipBounds;

    /**
     * @var \SkiaSharp\SKRectI
     * Gets the bounds of the current clip (in device coordinates).
     */
    public $DeviceClipBounds;

    /**
     * @var bool
     * To be added.
     */
    public $IsClipEmpty;

    /**
     * @var bool
     * To be added.
     */
    public $IsClipRect;

    /**
     * @var \SkiaSharp\SKMatrix
     * Gets the current matrix on the canvas.
     */
    public $TotalMatrix;

    /**
     * @var int
     * Gets the number of matrix/clip states on the canvas' private stack.
     */
    public $SaveCount;

    /**
     * @method bool QuickReject(\SkiaSharp\SKPath $path)
     * @method int SaveLayer(\SkiaSharp\SKRect $limit, \SkiaSharp\SKPaint $paint)
     * @method int SaveLayer(\SkiaSharp\SKPaint $paint)
     * @method void DrawColor(\SkiaSharp\SKColorF $color, \SkiaSharp\SKBlendMode $mode)
     * @method void DrawLine(float $x0, float $y0, float $x1, float $y1, \SkiaSharp\SKPaint $paint)
     * @method void Clear(\SkiaSharp\SKColor $color)
     * @method void Clear(\SkiaSharp\SKColorF $color)
     * @method void Translate(float $dx, float $dy)
     * @method void Scale(float $sx, float $sy)
     * @method void Scale(\SkiaSharp\SKPoint $size)
     * @method void Scale(float $sx, float $sy, float $px, float $py)
     * @method void RotateDegrees(float $degrees, float $px, float $py)
     * @method void RotateRadians(float $radians, float $px, float $py)
     * @method void Skew(float $sx, float $sy)
     * @method void DrawRect(float $x, float $y, float $w, float $h, \SkiaSharp\SKPaint $paint)
     * @method void DrawRoundRect(float $x, float $y, float $w, float $h, float $rx, float $ry, \SkiaSharp\SKPaint $paint)
     * @method void DrawRoundRect(\SkiaSharp\SKRect $rect, float $rx, float $ry, \SkiaSharp\SKPaint $paint)
     * @method void DrawRoundRect(\SkiaSharp\SKRect $rect, \SkiaSharp\SKSize $r, \SkiaSharp\SKPaint $paint)
     * @method void DrawOval(float $cx, float $cy, float $rx, float $ry, \SkiaSharp\SKPaint $paint)
     * @method void DrawOval(\SkiaSharp\SKPoint $c, \SkiaSharp\SKSize $r, \SkiaSharp\SKPaint $paint)
     * @method void DrawCircle(float $cx, float $cy, float $radius, \SkiaSharp\SKPaint $paint)
     * @method void DrawPoint(float $x, float $y, \SkiaSharp\SKPaint $paint)
     * @method void DrawPoint(\SkiaSharp\SKPoint $p, \SkiaSharp\SKColor $color)
     * @method void DrawPoint(float $x, float $y, \SkiaSharp\SKColor $color)
     * @method void DrawImage(\SkiaSharp\SKImage $image, float $x, float $y, \SkiaSharp\SKPaint $paint)
     * @method void DrawImage(\SkiaSharp\SKImage $image, \SkiaSharp\SKRect $dest, \SkiaSharp\SKPaint $paint)
     * @method void DrawImage(\SkiaSharp\SKImage $image, \SkiaSharp\SKRect $source, \SkiaSharp\SKRect $dest, \SkiaSharp\SKPaint $paint)
     * @method void DrawPicture(\SkiaSharp\SKPicture $picture, float $x, float $y, \SkiaSharp\SKPaint $paint)
     * @method void DrawPicture(\SkiaSharp\SKPicture $picture, \SkiaSharp\SKPoint $p, \SkiaSharp\SKPaint $paint)
     * @method void DrawDrawable(\SkiaSharp\SKDrawable $drawable, float $x, float $y)
     * @method void DrawBitmap(\SkiaSharp\SKBitmap $bitmap, float $x, float $y, \SkiaSharp\SKPaint $paint)
     * @method void DrawBitmap(\SkiaSharp\SKBitmap $bitmap, \SkiaSharp\SKRect $dest, \SkiaSharp\SKPaint $paint)
     * @method void DrawBitmap(\SkiaSharp\SKBitmap $bitmap, \SkiaSharp\SKRect $source, \SkiaSharp\SKRect $dest, \SkiaSharp\SKPaint $paint)
     * @method void DrawSurface(\SkiaSharp\SKSurface $surface, float $x, float $y, \SkiaSharp\SKPaint $paint)
     * @method void DrawText(\SkiaSharp\SKTextBlob $text, float $x, float $y, \SkiaSharp\SKPaint $paint)
     * @method void DrawText(string $text, float $x, float $y, \SkiaSharp\SKPaint $paint)
     * @method void DrawText(string $text, float $x, float $y, \SkiaSharp\SKFont $font, \SkiaSharp\SKPaint $paint)
     * @method void DrawText(array $text, \SkiaSharp\SKPoint $p, \SkiaSharp\SKPaint $paint)
     * @method void DrawText(array $text, float $x, float $y, \SkiaSharp\SKPaint $paint)
     * @method void DrawText(\System\IntPtr $buffer, int $length, \SkiaSharp\SKPoint $p, \SkiaSharp\SKPaint $paint)
     * @method void DrawText(\System\IntPtr $buffer, int $length, float $x, float $y, \SkiaSharp\SKPaint $paint)
     * @method void DrawPositionedText(array $text, array $points, \SkiaSharp\SKPaint $paint)
     * @method void DrawPositionedText(\System\IntPtr $buffer, int $length, array $points, \SkiaSharp\SKPaint $paint)
     * @method void DrawTextOnPath(string $text, \SkiaSharp\SKPath $path, float $hOffset, float $vOffset, \SkiaSharp\SKPaint $paint)
     * @method void DrawTextOnPath(string $text, \SkiaSharp\SKPath $path, \SkiaSharp\SKPoint $offset, bool $warpGlyphs, \SkiaSharp\SKPaint $paint)
     * @method void DrawTextOnPath(string $text, \SkiaSharp\SKPath $path, \SkiaSharp\SKPoint $offset, bool $warpGlyphs, \SkiaSharp\SKFont $font, \SkiaSharp\SKPaint $paint)
     * @method void DrawTextOnPath(array $text, \SkiaSharp\SKPath $path, \SkiaSharp\SKPoint $offset, \SkiaSharp\SKPaint $paint)
     * @method void DrawTextOnPath(array $text, \SkiaSharp\SKPath $path, float $hOffset, float $vOffset, \SkiaSharp\SKPaint $paint)
     * @method void DrawTextOnPath(\System\IntPtr $buffer, int $length, \SkiaSharp\SKPath $path, \SkiaSharp\SKPoint $offset, \SkiaSharp\SKPaint $paint)
     * @method void DrawTextOnPath(\System\IntPtr $buffer, int $length, \SkiaSharp\SKPath $path, float $hOffset, float $vOffset, \SkiaSharp\SKPaint $paint)
     * @method \SkiaSharp\SKData DrawUrlAnnotation(\SkiaSharp\SKRect $rect, string $value)
     * @method \SkiaSharp\SKData DrawNamedDestinationAnnotation(\SkiaSharp\SKPoint $point, string $value)
     * @method \SkiaSharp\SKData DrawLinkDestinationAnnotation(\SkiaSharp\SKRect $rect, string $value)
     * @method void DrawBitmapLattice(\SkiaSharp\SKBitmap $bitmap, array $xDivs, array $yDivs, \SkiaSharp\SKRect $dst, \SkiaSharp\SKPaint $paint)
     * @method void DrawImageLattice(\SkiaSharp\SKImage $image, array $xDivs, array $yDivs, \SkiaSharp\SKRect $dst, \SkiaSharp\SKPaint $paint)
     * @method void DrawVertices(\SkiaSharp\SKVertexMode $vmode, array $vertices, array $colors, \SkiaSharp\SKPaint $paint)
     * @method void DrawVertices(\SkiaSharp\SKVertexMode $vmode, array $vertices, array $texs, array $colors, \SkiaSharp\SKPaint $paint)
     * @method void DrawVertices(\SkiaSharp\SKVertexMode $vmode, array $vertices, array $texs, array $colors, array $indices, \SkiaSharp\SKPaint $paint)
     * @method void DrawVertices(\SkiaSharp\SKVertexMode $vmode, array $vertices, array $texs, array $colors, \SkiaSharp\SKBlendMode $mode, array $indices, \SkiaSharp\SKPaint $paint)
     * @method void DrawAtlas(\SkiaSharp\SKImage $atlas, array $sprites, array $transforms, array $colors, \SkiaSharp\SKBlendMode $mode, \SkiaSharp\SKPaint $paint)
     * @method void DrawAtlas(\SkiaSharp\SKImage $atlas, array $sprites, array $transforms, array $colors, \SkiaSharp\SKBlendMode $mode, \SkiaSharp\SKRect $cullRect, \SkiaSharp\SKPaint $paint)
     * @method void DrawPatch(array $cubics, array $colors, array $texCoords, \SkiaSharp\SKBlendMode $mode, \SkiaSharp\SKPaint $paint)
     */
    /**
     * Makes the canvas contents undefined.
     * @return void
     */
    public function Discard() {}

    /**
     * Checks to see if the specified rectangle, after being transformed by the current matrix, would lie completely outside of the current clip.
     * @param \SkiaSharp\SKRect $rect The rectangle to compare with the current clip.
     * @return bool Returns true if the rectangle (transformed by the canvas' matrix) does not intersect with the canvas' clip.
     */
    public function QuickReject($rect) {}

    /**
     * Saves the canvas state.
     * @return int The value to pass to  to balance this save.
     */
    public function Save() {}

    /**
     * To be added.
     * @return int To be added.
     */
    public function SaveLayer() {}

    /**
     * Fills the current clipping area with the specified color using the specified color and blend mode.
     * @param \SkiaSharp\SKColor $color The color to use to paint the clipping region.
     * @param \SkiaSharp\SKBlendMode $mode The blend mode for the color.
     * @return void
     */
    public function DrawColor($color, $mode = null) {}

    /**
     * Draws a line on the canvas.
     * @param \SkiaSharp\SKPoint $p0 The first point coordinates.
     * @param \SkiaSharp\SKPoint $p1 The second point coordinates.
     * @param \SkiaSharp\SKPaint $paint The paint to use when drawing the line.
     * @return void
     */
    public function DrawLine($p0, $p1, $paint) {}

    /**
     * Replaces all the pixels in the canvas' current clip with the  color.
     * @return void
     */
    public function Clear() {}

    /**
     * Restore the canvas state.
     * @return void
     */
    public function Restore() {}

    /**
     * Efficiently restores the state to a specific level.
     * @param int $count The number of  levels to restore from, or -1 to restore all the way back to the initial value.
     * @return void
     */
    public function RestoreToCount($count) {}

    /**
     * Pre-concatenates the current matrix with the specified translation.
     * @param \SkiaSharp\SKPoint $point The distance to translate.
     * @return void
     */
    public function Translate($point) {}

    /**
     * Pre-concatenates the current matrix with the specified scale.
     * @param float $s The amount to scale.
     * @return void
     */
    public function Scale($s) {}

    /**
     * Pre-concatenates the current matrix with the specified rotation.
     * @param float $degrees The number of degrees to rotate.
     * @return void
     */
    public function RotateDegrees($degrees) {}

    /**
     * Pre-concatenates the current matrix with the specified rotation.
     * @param float $radians The number of radians to rotate.
     * @return void
     */
    public function RotateRadians($radians) {}

    /**
     * Pre-concatenates the current matrix with the specified skew.
     * @param \SkiaSharp\SKPoint $skew The amount to skew.
     * @return void
     */
    public function Skew($skew) {}

    /**
     * Modify the current clip with the specified rectangle.
     * @param \SkiaSharp\SKRect $rect The rectangle to combine with the current clip.
     * @param \SkiaSharp\SKClipOperation $operation The clip operator to apply to the current clip.
     * @param bool $antialias Whether or not the clip should be antialiased.
     * @return void
     */
    public function ClipRect($rect, $operation = null, $antialias = null) {}

    /**
     * Modify the current clip with the specified rounded rectangle.
     * @param \SkiaSharp\SKRoundRect $rect The rounded rectangle to combine with the current clip.
     * @param \SkiaSharp\SKClipOperation $operation The clip operator to apply to the current clip
     * @param bool $antialias Whether or not the clip should be antialiased.
     * @return void
     */
    public function ClipRoundRect($rect, $operation = null, $antialias = null) {}

    /**
     * Modify the current clip with the specified path.
     * @param \SkiaSharp\SKPath $path The path to combine with the current clip.
     * @param \SkiaSharp\SKClipOperation $operation The clip operator to apply to the current clip
     * @param bool $antialias Whether or not the clip should be antialiased.
     * @return void
     */
    public function ClipPath($path, $operation = null, $antialias = null) {}

    /**
     * Modify the current clip with the specified region.
     * @param \SkiaSharp\SKRegion $region The region to combine with the current clip.
     * @param \SkiaSharp\SKClipOperation $operation The region operator to apply to the current clip.
     * @return void
     */
    public function ClipRegion($region, $operation = null) {}

    /**
     * Fills the current clipping path with the specified paint.
     * @param \SkiaSharp\SKPaint $paint The paint used to fill the current clipping path.
     * @return void
     */
    public function DrawPaint($paint) {}

    /**
     * Draws the outline of the specified region using the specified paint.
     * @param \SkiaSharp\SKRegion $region The region to be drawn.
     * @param \SkiaSharp\SKPaint $paint The paint to use when drawing the region.
     * @return void
     */
    public function DrawRegion($region, $paint) {}

    /**
     * Draws a rectangle in the canvas.
     * @param \SkiaSharp\SKRect $rect The rectangle to draw.
     * @param \SkiaSharp\SKPaint $paint The paint to use when drawing the rectangle.
     * @return void
     */
    public function DrawRect($rect, $paint) {}

    /**
     * Draws a rounded rectangle in the canvas.
     * @param \SkiaSharp\SKRoundRect $rect The rounded rectangle to draw.
     * @param \SkiaSharp\SKPaint $paint The paint to use when drawing the rectangle.
     * @return void
     */
    public function DrawRoundRect($rect, $paint) {}

    /**
     * Draws an oval on the canvas.
     * @param \SkiaSharp\SKRect $rect The bounding box for the oval.
     * @param \SkiaSharp\SKPaint $paint The paint to use when drawing the oval.
     * @return void
     */
    public function DrawOval($rect, $paint) {}

    /**
     * Draws a circle on the canvas.
     * @param \SkiaSharp\SKPoint $c The center coordinates.
     * @param float $radius The radius for the circle.
     * @param \SkiaSharp\SKPaint $paint The paint to use when drawing the circle.
     * @return void
     */
    public function DrawCircle($c, $radius, $paint) {}

    /**
     * Draws a path in the canvas.
     * @param \SkiaSharp\SKPath $path The path to draw.
     * @param \SkiaSharp\SKPaint $paint The paint to use when drawing the path.
     * @return void
     */
    public function DrawPath($path, $paint) {}

    /**
     * Draws an array of points, lines or a polygon in the canvas, one at a time.
     * @param \SkiaSharp\SKPointMode $mode Determines how the points array will be interpreted: as points, as coordinates to draw lines, or as coordinates of a polygon.
     * @param array $points The array of points to draw.
     * @param \SkiaSharp\SKPaint $paint The paint to use when drawing the points.
     * @return void
     */
    public function DrawPoints($mode, $points, $paint) {}

    /**
     * Draws a point in the canvas with the specified color.
     * @param \SkiaSharp\SKPoint $p The coordinates for the point to draw.
     * @param \SkiaSharp\SKPaint $paint The paint to use when drawing the point.
     * @return void
     */
    public function DrawPoint($p, $paint) {}

    /**
     * Draws an image on the canvas.
     * @param \SkiaSharp\SKImage $image The image to draw.
     * @param \SkiaSharp\SKPoint $p The destination coordinates for the image.
     * @param \SkiaSharp\SKPaint $paint The paint to use when drawing the image, or .
     * @return void
     */
    public function DrawImage($image, $p, $paint = null) {}

    /**
     * Draws a picture on the canvas.
     * @param \SkiaSharp\SKPicture $picture The picture to draw.
     * @param \SkiaSharp\SKPaint $paint The paint to use when drawing the picture, or .
     * @return void
     */
    public function DrawPicture($picture, $paint = null) {}

    /**
     * Draws a drawable on the canvas.
     * @param \SkiaSharp\SKDrawable $drawable The drawable to draw.
     * @param \SkiaSharp\SKPoint $p The destination coordinates for the drawable.
     * @return void
     */
    public function DrawDrawable($drawable, $p) {}

    /**
     * Draws a bitmap on the canvas.
     * @param \SkiaSharp\SKBitmap $bitmap The bitmap to draw.
     * @param \SkiaSharp\SKPoint $p The destination coordinates for the bitmap.
     * @param \SkiaSharp\SKPaint $paint The paint to use when drawing the bitmap.
     * @return void
     */
    public function DrawBitmap($bitmap, $p, $paint = null) {}

    /**
     * Draws a surface on the canvas.
     * @param \SkiaSharp\SKSurface $surface The surface to draw.
     * @param \SkiaSharp\SKPoint $p The destination coordinates for the surface.
     * @param \SkiaSharp\SKPaint $paint The paint to use when drawing the surface, or .
     * @return void
     */
    public function DrawSurface($surface, $p, $paint = null) {}

    /**
     * Draws text on the canvas at the specified coordinates.
     * @param string $text The text to draw.
     * @param \SkiaSharp\SKPoint $p The coordinates of the origin of the text being drawn.
     * @param \SkiaSharp\SKPaint $paint The paint to use when drawing the text.
     * @return void
     */
    public function DrawText($text, $p, $paint) {}

    /**
     * Draws glyphs of the text at specified locations on the canvas.
     * @param string $text The text to draw.
     * @param array $points The positions for each glyph in the  string.
     * @param \SkiaSharp\SKPaint $paint The paint to use when drawing the text.
     * @return void
     */
    public function DrawPositionedText($text, $points, $paint) {}

    /**
     * Draws text on the canvas following a path.
     * @param string $text The text to draw.
     * @param \SkiaSharp\SKPath $path The path the text should follow for its baseline.
     * @param \SkiaSharp\SKPoint $offset The offset to the path to add to the text's starting position.
     * @param \SkiaSharp\SKPaint $paint The paint to use when drawing the text.
     * @return void
     */
    public function DrawTextOnPath($text, $path, $offset, $paint) {}

    /**
     * Triggers the immediate execution of all pending draw operations.
     * @return void
     */
    public function Flush() {}

    /**
     * Send an key/value pair "annotation" to the canvas.
     * @param \SkiaSharp\SKRect $rect The bounds of the annotation.
     * @param string $key The name of the annotation.
     * @param \SkiaSharp\SKData $value The blob of data to attach to the annotation.
     * @return void
     */
    public function DrawAnnotation($rect, $key, $value) {}

    /**
     * Annotates the canvas by associating the specified URL with the specified rectangle (in local coordinates).
     * @param \SkiaSharp\SKRect $rect The bounds of the annotation.
     * @param \SkiaSharp\SKData $value The data that specifies the URL.
     * @return void
     */
    public function DrawUrlAnnotation($rect, $value) {}

    /**
     * Annotates the canvas by associating a name with the specified point (see ).
     * @param \SkiaSharp\SKPoint $point The location of the destination.
     * @param \SkiaSharp\SKData $value The data that specifies the name of the destination.
     * @return void
     */
    public function DrawNamedDestinationAnnotation($point, $value) {}

    /**
     * Annotates the canvas by making the specified rectangle link to a named destination (see ).
     * @param \SkiaSharp\SKRect $rect The bounds of the annotation.
     * @param \SkiaSharp\SKData $value The data that specifies the name of the link's destination.
     * @return void
     */
    public function DrawLinkDestinationAnnotation($rect, $value) {}

    /**
     * Draws the bitmap, stretched or shrunk differentially to fit into the destination rectangle.
     * @param \SkiaSharp\SKBitmap $bitmap The bitmap to draw.
     * @param \SkiaSharp\SKRectI $center The center region within the bitmap to logically divide the bitmap into 9 sections (3x3).
     * @param \SkiaSharp\SKRect $dst The region to draw the bitmap into.
     * @param \SkiaSharp\SKPaint $paint The paint to use when drawing the bitmap.
     * @return void
     */
    public function DrawBitmapNinePatch($bitmap, $center, $dst, $paint = null) {}

    /**
     * Draws the image, stretched or shrunk differentially to fit into the destination rectangle.
     * @param \SkiaSharp\SKImage $image The image to draw.
     * @param \SkiaSharp\SKRectI $center The center region within the image to logically divide the image into 9 sections (3x3).
     * @param \SkiaSharp\SKRect $dst The region to draw the image into.
     * @param \SkiaSharp\SKPaint $paint The paint to use when drawing the image, or .
     * @return void
     */
    public function DrawImageNinePatch($image, $center, $dst, $paint = null) {}

    /**
     * Draws the bitmap, stretched or shrunk differentially to fit into the destination rectangle.
     * @param \SkiaSharp\SKBitmap $bitmap The bitmap to draw.
     * @param \SkiaSharp\SKLattice $lattice The lattice that describes the areas of the bitmap to stretch or shrink.
     * @param \SkiaSharp\SKRect $dst The region to draw the bitmap into.
     * @param \SkiaSharp\SKPaint $paint The paint to use when drawing the bitmap.
     * @return void
     */
    public function DrawBitmapLattice($bitmap, $lattice, $dst, $paint = null) {}

    /**
     * Draws the image, stretched or shrunk differentially to fit into the destination rectangle.
     * @param \SkiaSharp\SKImage $image The image to draw.
     * @param \SkiaSharp\SKLattice $lattice The lattice that describes the areas of the image to stretch or shrink.
     * @param \SkiaSharp\SKRect $dst The region to draw the image into.
     * @param \SkiaSharp\SKPaint $paint The paint to use when drawing the image, or .
     * @return void
     */
    public function DrawImageLattice($image, $lattice, $dst, $paint = null) {}

    /**
     * Sets the current matrix to identity.
     * @return void
     */
    public function ResetMatrix() {}

    /**
     * Replaces the current matrix with a copy of the specified matrix.
     * @param \SkiaSharp\SKMatrix $matrix The matrix that will be copied into the current matrix.
     * @return void
     */
    public function SetMatrix($matrix) {}

    /**
     * Draws a set of vertices.
     * @param \SkiaSharp\SKVertices $vertices The mesh to draw.
     * @param \SkiaSharp\SKBlendMode $mode The blend mode to use to combine the colors with the texture, before being drawn using the paint. Used if both texture coordinates and colors are present.
     * @param \SkiaSharp\SKPaint $paint The shader/texture.
     * @return void
     */
    public function DrawVertices($vertices, $mode, $paint) {}

    /**
     * To be added.
     * @param \SkiaSharp\SKRect $oval To be added.
     * @param float $startAngle To be added.
     * @param float $sweepAngle To be added.
     * @param bool $useCenter To be added.
     * @param \SkiaSharp\SKPaint $paint To be added.
     * @return void
     */
    public function DrawArc($oval, $startAngle, $sweepAngle, $useCenter, $paint) {}

    /**
     * To be added.
     * @param \SkiaSharp\SKRoundRect $outer To be added.
     * @param \SkiaSharp\SKRoundRect $inner To be added.
     * @param \SkiaSharp\SKPaint $paint To be added.
     * @return void
     */
    public function DrawRoundRectDifference($outer, $inner, $paint) {}

    /**
     * To be added.
     * @param \SkiaSharp\SKImage $atlas To be added.
     * @param array $sprites To be added.
     * @param array $transforms To be added.
     * @param \SkiaSharp\SKPaint $paint To be added.
     * @return void
     */
    public function DrawAtlas($atlas, $sprites, $transforms, $paint) {}

    /**
     * To be added.
     * @param array $cubics To be added.
     * @param array $colors To be added.
     * @param array $texCoords To be added.
     * @param \SkiaSharp\SKPaint $paint To be added.
     * @return void
     */
    public function DrawPatch($cubics, $colors, $texCoords, $paint) {}

}
