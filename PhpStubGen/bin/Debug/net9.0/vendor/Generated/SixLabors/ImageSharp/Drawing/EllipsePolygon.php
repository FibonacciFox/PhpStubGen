<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Drawing;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Drawing.EllipsePolygon
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A shape made up of a single path made up of one of more s
 */
class EllipsePolygon implements \SixLabors\ImageSharp\Drawing\IPath, \SixLabors\ImageSharp\Drawing\ISimplePath
{
    /**
     * @var \SixLabors\ImageSharp\RectangleF
     */
    public $Bounds;

    /**
     * @var float
     */
    public $Length;

    /**
     * @param \SixLabors\ImageSharp\PointF $point
     * @return \SixLabors\ImageSharp\Drawing\PointInfo
     */
    public function Distance($point) {}

    /**
     * Transforms the rectangle using specified matrix.
     * @param \System\Numerics\Matrix3x2 $matrix The matrix.
     * @return \SixLabors\ImageSharp\Drawing\EllipsePolygon A new path with the matrix applied to it.
     */
    public function Transform($matrix) {}

    /**
     * Determines whether the  contains the specified point
     * @param \SixLabors\ImageSharp\PointF $point The point.
     * @return bool true if the  contains the specified point; otherwise, false.
     */
    public function Contains($point) {}

    /**
     * @param float $distanceAlongPath
     * @return \SixLabors\ImageSharp\Drawing\SegmentInfo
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

    /**
     * Based on a line described by  and populate a buffer for all points on the polygon that the line intersects.
     * @param \SixLabors\ImageSharp\PointF $start The start point of the line.
     * @param \SixLabors\ImageSharp\PointF $end The end point of the line.
     * @param array $buffer The buffer that will be populated with intersections.
     * @param int $offset The offset within the buffer to start.
     * @return int The number of intersections populated into the buffer.
     */
    public function FindIntersections($start, $end, $buffer, $offset) {}

    /**
     * Returns this path with all figures closed.
     * @return \SixLabors\ImageSharp\Drawing\IPath Returns the path as a closed path.
     */
    public function AsClosedPath() {}

    /**
     * @return bool
     */
    public function get_IsClosed() {}

}
