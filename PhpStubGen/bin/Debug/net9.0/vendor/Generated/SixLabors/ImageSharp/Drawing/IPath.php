<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Drawing;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Drawing.IPath
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a logic path that can be drawn
 */
interface IPath
{
    /**
     * @property \SixLabors\ImageSharp\Drawing\PathTypes $PathType Gets a value indicating whether this instance is closed, open or a composite path with a mixture of open and closed figures.
     * @property \SixLabors\ImageSharp\RectangleF $Bounds Gets the bounds enclosing the path
     * @property int $MaxIntersections Gets the maximum number intersections that a shape can have when testing a line.
     * @property float $Length Gets the length of the path.
     */
    /**
     * Calculates the point a certain distance along a path.
     * @param float $distanceAlongPath The distance along the path to find details of.
     * @return \SixLabors\ImageSharp\Drawing\SegmentInfo Returns details about a point along a path.
     */
    public function PointAlongPath($distanceAlongPath);

    /**
     * Calculates the distance along and away from the path for a specified point.
     * @param \SixLabors\ImageSharp\PointF $point The point along the path.
     * @return \SixLabors\ImageSharp\Drawing\PointInfo Returns details about the point and its distance away from the path.
     */
    public function Distance($point);

    /**
     * Based on a line described by  and populate a buffer for all points on the polygon that the line intersects.
     * @param \SixLabors\ImageSharp\PointF $start The start point of the line.
     * @param \SixLabors\ImageSharp\PointF $end The end point of the line.
     * @param array $buffer The buffer that will be populated with intersections.
     * @param int $offset The offset within the buffer to start.
     * @return int The number of intersections populated into the buffer.
     */
    public function FindIntersections($start, $end, $buffer, $offset);

    /**
     * Determines whether the  contains the specified point
     * @param \SixLabors\ImageSharp\PointF $point The point.
     * @return bool true if the  contains the specified point; otherwise, false.
     */
    public function Contains($point);

    /**
     * Transforms the path using the specified matrix.
     * @param \System\Numerics\Matrix3x2 $matrix The matrix.
     * @return \SixLabors\ImageSharp\Drawing\IPath A new path with the matrix applied to it.
     */
    public function Transform($matrix);

    /**
     * Returns this path with all figures closed.
     * @return \SixLabors\ImageSharp\Drawing\IPath Returns the path as a closed path.
     */
    public function AsClosedPath();

    /**
     * @method int FindIntersections(\SixLabors\ImageSharp\PointF $start, \SixLabors\ImageSharp\PointF $end, array $buffer, int $offset, \SixLabors\ImageSharp\Drawing\IntersectionRule $intersectionRule)
     */
}
