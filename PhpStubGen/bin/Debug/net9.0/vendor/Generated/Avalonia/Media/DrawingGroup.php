<?php
declare(strict_types=1);

namespace Avalonia\Media;

/**
 * Stub generated from .NET type Avalonia.Media.DrawingGroup
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class DrawingGroup extends \Avalonia\Media\Drawing
{
    /**
     * @var float
     */
    public $Opacity;

    /**
     * @var \Avalonia\Media\Transform
     */
    public $Transform;

    /**
     * @var \Avalonia\Media\Geometry
     */
    public $ClipGeometry;

    /**
     * @var \Avalonia\Media\IBrush
     */
    public $OpacityMask;

    /**
     * @var \Avalonia\Media\DrawingCollection
     * Gets or sets the collection that contains the child geometries.
     */
    public $Children;

    /**
     * @return \Avalonia\Media\DrawingContext
     */
    public function Open() {}

    /**
     * @return \Avalonia\Rect
     */
    public function GetBounds() {}

}
