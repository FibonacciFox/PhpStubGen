<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Drawing;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Drawing.ComplexPolygon
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a complex polygon made up of one or more shapes overlayed on each other, where overlaps causes holes.
 */
class ComplexPolygon implements \SixLabors\ImageSharp\Drawing\IPath
{
    /**
     * @var float
     * Gets the length of the path.
     */
    public $Length;

    /**
     * @var \SixLabors\ImageSharp\Drawing\PathTypes
     * Gets a value indicating whether this instance is closed, open or a composite path with a mixture of open and closed figures.
     */
    public $PathType;

    /**
     * @var \SixLabors\ImageSharp\RectangleF
     * Gets the bounding box of this shape.
     */
    public $Bounds;

    /**
     * @var int
     * Gets the maximum number intersections that a shape can have when testing a line.
     */
    public $MaxIntersections;

    /**
     * @method int FindIntersections(\SixLabors\ImageSharp\PointF $start, \SixLabors\ImageSharp\PointF $end, array $buffer, int $offset, \SixLabors\ImageSharp\Drawing\IntersectionRule $intersectionRule)
     */
    /**
     * the distance of the point from the outline of the shape, if the value is negative it is inside the polygon bounds
     * @param \SixLabors\ImageSharp\PointF $point The point.
     * @return \SixLabors\ImageSharp\Drawing\PointInfo Returns the distance from thr shape to the point
     */
    public function Distance($point) {}

    /**
     * Based on a line described by  and populate a buffer for all points on all the polygons, that make up this complex shape, that the line intersects.
     * @param \SixLabors\ImageSharp\PointF $start The start point of the line.
     * @param \SixLabors\ImageSharp\PointF $end The end point of the line.
     * @param array $buffer The buffer that will be populated with intersections.
     * @param int $offset The offset within the buffer
     * @return int The number of intersections populated into the buffer.
     */
    public function FindIntersections($start, $end, $buffer, $offset) {}

    /**
     * Determines whether the  contains the specified point
     * @param \SixLabors\ImageSharp\PointF $point The point.
     * @return bool true if the  contains the specified point; otherwise, false.
     */
    public function Contains($point) {}

    /**
     * Transforms the shape using the specified matrix.
     * @param \System\Numerics\Matrix3x2 $matrix The matrix.
     * @return \SixLabors\ImageSharp\Drawing\IPath A new shape with the matrix applied to it.
     */
    public function Transform($matrix) {}

    /**
     * Converts a path to a closed path.
     * @return \SixLabors\ImageSharp\Drawing\IPath Returns the path as a closed path.
     */
    public function AsClosedPath() {}

    /**
     * Calculates the point a certain distance a path.
     * @param float $distanceAlongPath The distance along the path to find details of.
     * @return \SixLabors\ImageSharp\Drawing\SegmentInfo Returns details about a point along a path.
     */
    public function PointAlongPath($distanceAlongPath) {}

    /**
     * @return \SixLabors\ImageSharp\Drawing\PathTypes
     */
    public function get_PathType() {}

    /**
     * @return \SixLabors\ImageSharp\RectangleF
     */
    public function get_Bounds() {}

    /**
     * @return int
     */
    public function get_MaxIntersections() {}

    /**
     * @return float
     */
    public function get_Length() {}

}
