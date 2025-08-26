<?php
declare(strict_types=1);

namespace Avalonia\Media;

/**
 * Stub generated from .NET type Avalonia.Media.EllipseGeometry
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents the geometry of an ellipse or circle.
 */
class EllipseGeometry extends \Avalonia\Media\Geometry
{
    /**
     * @var \Avalonia\Rect
     * Gets or sets a rect that defines the bounds of the ellipse.
     */
    public $Rect;

    /**
     * @var float
     * Gets or sets a double that defines the radius in the X-axis of the ellipse.
     */
    public $RadiusX;

    /**
     * @var float
     * Gets or sets a double that defines the radius in the Y-axis of the ellipse.
     */
    public $RadiusY;

    /**
     * @var \Avalonia\Point
     * Gets or sets a point that defines the center of the ellipse.
     */
    public $Center;

    /**
     * @return \Avalonia\Media\Geometry
     */
    public function Clone() {}

}
