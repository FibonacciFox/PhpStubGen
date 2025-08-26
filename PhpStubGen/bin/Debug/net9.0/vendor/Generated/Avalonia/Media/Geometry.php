<?php
declare(strict_types=1);

namespace Avalonia\Media;

/**
 * Stub generated from .NET type Avalonia.Media.Geometry
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines a geometric shape.
 */
abstract class Geometry extends \Avalonia\AvaloniaObject
{
    /**
     * @var \Avalonia\Rect
     * Gets the geometry's bounding rectangle.
     */
    public $Bounds;

    /**
     * @var \Avalonia\Media\Transform
     * Gets or sets a transform to apply to the geometry.
     */
    public $Transform;

    /**
     * @var float
     * Gets the geometry's total length as if all its contours are placed in a straight line.
     */
    public $ContourLength;

    /**
     * @var \Pchp\Core\ClrEvent
     * Raised when the geometry changes.
     * Use: $hook = $this->Changed->add(callable $callback);
     */
    public $Changed;

    /**
     * Creates a  from a string.
     * @param string $s The string.
     * @return \Avalonia\Media\Geometry A .
     */
    public static function Parse($s) {}

    /**
     * Clones the geometry.
     * @return \Avalonia\Media\Geometry A cloned geometry.
     */
    public function Clone() {}

    /**
     * Gets the geometry's bounding rectangle with the specified pen.
     * @param \Avalonia\Media\IPen $pen The stroke thickness.
     * @return \Avalonia\Rect The bounding rectangle.
     */
    public function GetRenderBounds($pen) {}

    /**
     * Indicates whether the geometry's fill contains the specified point.
     * @param \Avalonia\Point $point The point.
     * @return bool true if the geometry contains the point; otherwise, false.
     */
    public function FillContains($point) {}

    /**
     * Indicates whether the geometry's stroke contains the specified point.
     * @param \Avalonia\Media\IPen $pen The pen to use.
     * @param \Avalonia\Point $point The point.
     * @return bool true if the geometry contains the point; otherwise, false.
     */
    public function StrokeContains($pen, $point) {}

    /**
     * Gets a  that is the shape defined by the stroke on the Geometry produced by the specified Pen.
     * @param \Avalonia\Media\IPen $pen The pen to use.
     * @return \Avalonia\Media\Geometry The outlined geometry.
     */
    public function GetWidenedGeometry($pen) {}

    /**
     * Combines the two geometries using the specified  and applies the specified transform to the resulting geometry.
     * @param \Avalonia\Media\Geometry $geometry1 The first geometry to combine.
     * @param \Avalonia\Media\RectangleGeometry $geometry2 The second geometry to combine.
     * @param \Avalonia\Media\GeometryCombineMode $combineMode One of the enumeration values that specifies how the geometries are combined.
     * @param \Avalonia\Media\Transform $transform A transformation to apply to the combined geometry, or null.
     * @return \Avalonia\Media\Geometry
     */
    public static function Combine($geometry1, $geometry2, $combineMode, $transform = null) {}

}
