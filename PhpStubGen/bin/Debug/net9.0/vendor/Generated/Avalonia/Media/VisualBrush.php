<?php
declare(strict_types=1);

namespace Avalonia\Media;

/**
 * Stub generated from .NET type Avalonia.Media.VisualBrush
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Paints an area with an .
 */
class VisualBrush extends \Avalonia\Media\TileBrush implements \Avalonia\Media\ISceneBrush
{
    /**
     * @var \Avalonia\Visual
     * Gets or sets the visual to draw.
     */
    public $Visual;

    /**
     * @return \Avalonia\Media\ISceneBrushContent
     */
    public function CreateContent() {}

}
