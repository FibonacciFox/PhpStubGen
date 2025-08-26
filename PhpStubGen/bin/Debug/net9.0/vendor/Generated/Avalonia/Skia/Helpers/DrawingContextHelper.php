<?php
declare(strict_types=1);

namespace Avalonia\Skia\Helpers;

/**
 * Stub generated from .NET type Avalonia.Skia.Helpers.DrawingContextHelper
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class DrawingContextHelper
{
    /**
     * @method \System\Threading\Tasks\Task RenderAsync(\SkiaSharp\SKCanvas $canvas, \Avalonia\Visual $visual, \Avalonia\Rect $clipRect, \Avalonia\Vector $dpi)
     */
    /**
     * @param \SkiaSharp\SKCanvas $canvas
     * @param \Avalonia\Visual $visual
     * @return \System\Threading\Tasks\Task
     */
    public static function RenderAsync($canvas, $visual) {}

    /**
     * Wrap Skia canvas in drawing context so we can use Avalonia api to render to external skia canvas this is useful in scenarios where canvas is not controlled by application, but received from another non avalonia api like: SKCanvas canvas = SKDocument.BeginPage(...);
     * @param \SkiaSharp\SKCanvas $canvas Skia canvas to render into.
     * @param \Avalonia\Vector $dpi
     * @return \Avalonia\Platform\IDrawingContextImpl DrawingContext
     */
    public static function WrapSkiaCanvas($canvas, $dpi) {}

}
