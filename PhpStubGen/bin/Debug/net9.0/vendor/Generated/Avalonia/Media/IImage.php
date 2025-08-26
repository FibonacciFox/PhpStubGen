<?php
declare(strict_types=1);

namespace Avalonia\Media;

/**
 * Stub generated from .NET type Avalonia.Media.IImage
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a raster or vector image.
 */
interface IImage
{
    /**
     * @property \Avalonia\Size $Size Gets the size of the image, in device independent pixels.
     */
    /**
     * Draws the image to a .
     * @param \Avalonia\Media\DrawingContext $context The drawing context.
     * @param \Avalonia\Rect $sourceRect The rect in the image to draw.
     * @param \Avalonia\Rect $destRect The rect in the output to draw to.
     * @return void
     */
    public function Draw($context, $sourceRect, $destRect);

}
