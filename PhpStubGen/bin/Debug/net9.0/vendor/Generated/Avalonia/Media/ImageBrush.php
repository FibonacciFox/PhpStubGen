<?php
declare(strict_types=1);

namespace Avalonia\Media;

/**
 * Stub generated from .NET type Avalonia.Media.ImageBrush
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Paints an area with an .
 */
class ImageBrush extends \Avalonia\Media\TileBrush implements \Avalonia\Media\IImageBrush, \Avalonia\Media\IMutableBrush
{
    /**
     * @var \Avalonia\Media\IImageBrushSource
     * Gets or sets the image to draw.
     */
    public $Source;

    /**
     * @return \Avalonia\Media\IImmutableBrush
     */
    public function ToImmutable() {}

    /**
     * @return \Avalonia\Media\IImageBrushSource
     */
    public function get_Source() {}

}
