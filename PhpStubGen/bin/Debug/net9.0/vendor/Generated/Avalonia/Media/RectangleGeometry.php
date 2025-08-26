<?php
declare(strict_types=1);

namespace Avalonia\Media;

/**
 * Stub generated from .NET type Avalonia.Media.RectangleGeometry
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents the geometry of a rectangle.
 */
class RectangleGeometry extends \Avalonia\Media\Geometry
{
    /**
     * @var float
     * Gets or sets the radius on the X-axis used to round the corners of the rectangle. Corner radii are represented by an ellipse so this is the X-axis width of the ellipse.
     */
    public $RadiusX;

    /**
     * @var float
     * Gets or sets the radius on the Y-axis used to round the corners of the rectangle. Corner radii are represented by an ellipse so this is the Y-axis height of the ellipse.
     */
    public $RadiusY;

    /**
     * @var \Avalonia\Rect
     * Gets or sets the bounds of the rectangle.
     */
    public $Rect;

    /**
     * @return \Avalonia\Media\Geometry
     */
    public function Clone() {}

}
