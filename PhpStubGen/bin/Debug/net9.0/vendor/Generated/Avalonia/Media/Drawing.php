<?php
declare(strict_types=1);

namespace Avalonia\Media;

/**
 * Stub generated from .NET type Avalonia.Media.Drawing
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Abstract class that describes a 2-D drawing.
 */
abstract class Drawing extends \Avalonia\AvaloniaObject
{
    /**
     * Draws this drawing to the given .
     * @param \Avalonia\Media\DrawingContext $context The drawing context.
     * @return void
     */
    public function Draw($context) {}

    /**
     * Gets the drawing's bounding rectangle.
     * @return \Avalonia\Rect
     */
    public function GetBounds() {}

}
