<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Drawing;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Drawing.RectangularPolygon
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A way of optimizing drawing rectangles.
 */
class RectangularPolygon implements \SixLabors\ImageSharp\Drawing\IPath, \SixLabors\ImageSharp\Drawing\ISimplePath
{
    /**
     * @var \SixLabors\ImageSharp\PointF
     * Gets the location.
     */
    public $Location;

    /**
     * @var float
     * Gets the left.
     */
    public $Left;

    /**
     * @var float
     * Gets the X.
     */
    public $X;

    /**
     * @var float
     * Gets the right.
     */
    public $Right;

    /**
     * @var float
     * Gets the top.
     */
    public $Top;

    /**
     * @var float
     * Gets the Y.
     */
    public $Y;

    /**
     * @var float
     * Gets the bottom.
     */
    public $Bottom;

    /**
     * @var \SixLabors\ImageSharp\SizeF
     * Gets the size.
     */
    public $Size;

    /**
     * @var float
     * Gets the size.
     */
    public $Width;

    /**
     * @var float
     * Gets the height.
     */
    public $Height;

    /**
     * @var \SixLabors\ImageSharp\PointF
     * Gets the center.
     */
    public $Center;

    /**
     * @method int FindIntersections(\SixLabors\ImageSharp\PointF $start, \SixLabors\ImageSharp\PointF $end, array $buffer, int $offset, \SixLabors\ImageSharp\Drawing\IntersectionRule $intersectionRule)
     * @method bool Equals(\System\Object $obj)
     */
    /**
     * Determines if the specified point is contained within the rectangular region defined by this .
     * @param \SixLabors\ImageSharp\PointF $point The point.
     * @return bool The
     */
    public function Contains($point) {}

    /**
     * @param \SixLabors\ImageSharp\PointF $start
     * @param \SixLabors\ImageSharp\PointF $end
     * @param array $buffer
     * @param int $offset
     * @return int
     */
    public function FindIntersections($start, $end, $buffer, $offset) {}

    /**
     * Transforms the rectangle using specified matrix.
     * @param \System\Numerics\Matrix3x2 $matrix The matrix.
     * @return \SixLabors\ImageSharp\Drawing\IPath A new shape with the matrix applied to it.
     */
    public function Transform($matrix) {}

    /**
     * @param float $distanceAlongPath
     * @return \SixLabors\ImageSharp\Drawing\SegmentInfo
     */
    public function PointAlongPath($distanceAlongPath) {}

    /**
     * Calculates the distance along and away from the path for a specified point.
     * @param \SixLabors\ImageSharp\PointF $point The point along the path.
     * @return \SixLabors\ImageSharp\Drawing\PointInfo Returns details about the point and its distance away from the path.
     */
    public function Distance($point) {}

    /**
     * Returns whether the rectangles are equal.
     * @param \SixLabors\ImageSharp\Drawing\RectangularPolygon $other The other recentalge.
     * @return bool Returns a value indicating if the rectangles are equal.
     */
    public function Equals($other) {}

    /**
     * Serves as the default hash function.
     * @return int A hash code for the current object.
     */
    public function GetHashCode() {}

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
     * Returns this path with all figures closed.
     * @return \SixLabors\ImageSharp\Drawing\IPath Returns the path as a closed path.
     */
    public function AsClosedPath() {}

    /**
     * @return bool
     */
    public function get_IsClosed() {}

}
