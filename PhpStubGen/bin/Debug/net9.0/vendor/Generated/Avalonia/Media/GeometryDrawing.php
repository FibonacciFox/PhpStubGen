<?php
declare(strict_types=1);

namespace Avalonia\Media;

/**
 * Stub generated from .NET type Avalonia.Media.GeometryDrawing
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a drawing operation that combines a geometry with and brush and/or pen to produce rendered content.
 */
class GeometryDrawing extends \Avalonia\Media\Drawing
{
    /**
     * @var \Avalonia\Media\Geometry
     * Gets or sets the  that describes the shape of this .
     */
    public $Geometry;

    /**
     * @var \Avalonia\Media\IBrush
     * Gets or sets the  used to fill the interior of the shape described by this .
     */
    public $Brush;

    /**
     * @var \Avalonia\Media\IPen
     * Gets or sets the  used to stroke this .
     */
    public $Pen;

    /**
     * @return \Avalonia\Rect
     */
    public function GetBounds() {}

}
