<?php
declare(strict_types=1);

namespace Avalonia;

/**
 * Stub generated from .NET type Avalonia.VisualExtensions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Extension methods for .
 */
abstract class VisualExtensions
{
    /**
     * Converts a point from screen to client coordinates.
     * @param \Avalonia\Visual $visual The visual.
     * @param \Avalonia\PixelPoint $point The point in screen coordinates.
     * @return \Avalonia\Point The point in client coordinates.
     */
    public static function PointToClient($visual, $point) {}

    /**
     * Converts a point from client to screen coordinates.
     * @param \Avalonia\Visual $visual The visual.
     * @param \Avalonia\Point $point The point in client coordinates.
     * @return \Avalonia\PixelPoint The point in screen coordinates.
     */
    public static function PointToScreen($visual, $point) {}

}
