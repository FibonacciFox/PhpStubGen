<?php
declare(strict_types=1);

namespace Avalonia\Media;

/**
 * Stub generated from .NET type Avalonia.Media.ImageDrawing
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Draws an image within a region defined by a .
 */
class ImageDrawing extends \Avalonia\Media\Drawing
{
    /**
     * @var \Avalonia\Media\IImage
     * Gets or sets the source of the image.
     */
    public $ImageSource;

    /**
     * @var \Avalonia\Rect
     * Gets or sets region in which the image is drawn.
     */
    public $Rect;

    /**
     * @return \Avalonia\Rect
     */
    public function GetBounds() {}

}
