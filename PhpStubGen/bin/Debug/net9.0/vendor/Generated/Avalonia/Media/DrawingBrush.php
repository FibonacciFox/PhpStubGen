<?php
declare(strict_types=1);

namespace Avalonia\Media;

/**
 * Stub generated from .NET type Avalonia.Media.DrawingBrush
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Paints an area with an .
 */
class DrawingBrush extends \Avalonia\Media\TileBrush implements \Avalonia\Media\ISceneBrush
{
    /**
     * @var \Avalonia\Media\Drawing
     * Gets or sets the visual to draw.
     */
    public $Drawing;

    /**
     * @return \Avalonia\Media\ISceneBrushContent
     */
    public function CreateContent() {}

}
