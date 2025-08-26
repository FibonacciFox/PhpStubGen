<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Drawing;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Drawing.Path
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A aggregate of s making a single logical path
 */
class Path implements \SixLabors\ImageSharp\Drawing\IPath, \SixLabors\ImageSharp\Drawing\ISimplePath
{
    /**
     * @var float
     * Gets the length of the path.
     */
    public $Length;

    /**
     * @var \SixLabors\ImageSharp\RectangleF
     */
    public $Bounds;

    /**
     * @var \SixLabors\ImageSharp\Drawing\PathTypes
     * Gets a value indicating whether this instance is closed, open or a composite path with a mixture of open and closed figures.
     */
    public $PathType;

    /**
     * @var int
     * Gets the maximum number intersections that a shape can have when testing a line.
     */
    public $MaxIntersections;

    /**
     * @method int FindIntersections(\SixLabors\ImageSharp\PointF $start, \SixLabors\ImageSharp\PointF $end, array $buffer, int $offset, \SixLabors\ImageSharp\Drawing\IntersectionRule $intersectionRule)
     */
    /**
     * @param \SixLabors\ImageSharp\PointF $point
     * @return \SixLabors\ImageSharp\Drawing\PointInfo
     */
    public function Distance($point) {}

    /**
     * Transforms the rectangle using specified matrix.
     * @param \System\Numerics\Matrix3x2 $matrix The matrix.
     * @return \SixLabors\ImageSharp\Drawing\IPath A new path with the matrix applied to it.
     */
    public function Transform($matrix) {}

    /**
     * Returns this polygon as a path
     * @return \SixLabors\ImageSharp\Drawing\IPath This polygon as a path
     */
    public function AsClosedPath() {}

    /**
     * @param \SixLabors\ImageSharp\PointF $start
     * @param \SixLabors\ImageSharp\PointF $end
     * @param array $buffer
     * @param int $offset
     * @return int
     */
    public function FindIntersections($start, $end, $buffer, $offset) {}

    /**
     * Determines whether the  contains the specified point
     * @param \SixLabors\ImageSharp\PointF $point The point.
     * @return bool true if the  contains the specified point; otherwise, false.
     */
    public function Contains($point) {}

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

    /**
     * @return bool
     */
    public function get_IsClosed() {}

}
