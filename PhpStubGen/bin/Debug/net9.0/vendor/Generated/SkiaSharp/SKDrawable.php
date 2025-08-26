<?php
declare(strict_types=1);

namespace SkiaSharp;

/**
 * Stub generated from .NET type SkiaSharp.SKDrawable
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents the base class for objects that draw into .
 */
class SKDrawable extends \SkiaSharp\SKObject implements \SkiaSharp\ISKReferenceCounted
{
    /**
     * @var int
     * Gets the unique value for this instance.
     */
    public $GenerationId;

    /**
     * @var \SkiaSharp\SKRect
     * Gets the conservative bounds of what the drawable will draw.
     */
    public $Bounds;

    /**
     * Draw the current drawable onto the specified canvas.
     * @param \SkiaSharp\SKCanvas $canvas The canvas to draw on.
     * @param float $x The amount to translate along the x-coordinate.
     * @param float $y The amount to translate along the y-coordinate.
     * @return void
     */
    public function Draw($canvas, $x, $y) {}

    /**
     * Create an immutable snapshot of the drawing.
     * @return \SkiaSharp\SKPicture Returns the  snapshot.
     */
    public function Snapshot() {}

    /**
     * Invalidate the drawing generation ID, indicating that the drawing has changed.
     * @return void
     */
    public function NotifyDrawingChanged() {}

    /**
     * @return \System\IntPtr
     */
    public function get_Handle() {}

}
