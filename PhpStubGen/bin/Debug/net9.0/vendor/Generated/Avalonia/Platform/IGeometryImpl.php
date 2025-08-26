<?php
declare(strict_types=1);

namespace Avalonia\Platform;

/**
 * Stub generated from .NET type Avalonia.Platform.IGeometryImpl
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines the platform-specific interface for a .
 */
interface IGeometryImpl
{
    /**
     * @property \Avalonia\Rect $Bounds Gets the geometry's bounding rectangle.
     * @property float $ContourLength Gets the geometry's total length as if all its contours are placed in a straight line.
     */
    /**
     * Gets the geometry's bounding rectangle with the specified pen.
     * @param \Avalonia\Media\IPen $pen The pen to use. May be null.
     * @return \Avalonia\Rect The bounding rectangle.
     */
    public function GetRenderBounds($pen);

    /**
     * Gets a geometry that is the shape defined by the stroke on the geometry produced by the specified Pen.
     * @param \Avalonia\Media\IPen $pen The pen to use.
     * @return \Avalonia\Platform\IGeometryImpl The outlined geometry.
     */
    public function GetWidenedGeometry($pen);

    /**
     * Indicates whether the geometry's fill contains the specified point.
     * @param \Avalonia\Point $point The point.
     * @return bool true if the geometry contains the point; otherwise, false.
     */
    public function FillContains($point);

    /**
     * Intersects the geometry with another geometry.
     * @param \Avalonia\Platform\IGeometryImpl $geometry The other geometry.
     * @return \Avalonia\Platform\IGeometryImpl A new  representing the intersection or null when the operation failed.
     */
    public function Intersect($geometry);

    /**
     * Indicates whether the geometry's stroke contains the specified point.
     * @param \Avalonia\Media\IPen $pen The stroke to use.
     * @param \Avalonia\Point $point The point.
     * @return bool true if the geometry contains the point; otherwise, false.
     */
    public function StrokeContains($pen, $point);

    /**
     * Makes a clone of the geometry with the specified transform.
     * @param \Avalonia\Matrix $transform The transform.
     * @return \Avalonia\Platform\ITransformedGeometryImpl The cloned geometry.
     */
    public function WithTransform($transform);

}
