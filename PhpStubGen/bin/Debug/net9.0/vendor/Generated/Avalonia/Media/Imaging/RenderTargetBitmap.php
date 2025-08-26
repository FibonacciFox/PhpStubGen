<?php
declare(strict_types=1);

namespace Avalonia\Media\Imaging;

/**
 * Stub generated from .NET type Avalonia.Media.Imaging.RenderTargetBitmap
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A bitmap that holds the rendering of a .
 */
class RenderTargetBitmap extends \Avalonia\Media\Imaging\Bitmap
{
    /**
     * @method \Avalonia\Media\DrawingContext CreateDrawingContext(bool $clear)
     */
    /**
     * Renders a visual to the .
     * @param \Avalonia\Visual $visual The visual to render.
     * @return void
     */
    public function Render($visual) {}

    /**
     * Creates a  for drawing to the . Clears the current image data to transparent.
     * @return \Avalonia\Media\DrawingContext The drawing context.
     */
    public function CreateDrawingContext() {}

    /**
     * @return void
     */
    public function Dispose() {}

}
