<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Drawing;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Drawing.CubicBezierLineSegment
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a line segment that contains a lists of control points that will be rendered as a cubic bezier curve
 */
class CubicBezierLineSegment implements \SixLabors\ImageSharp\Drawing\ILineSegment
{
    /**
     * @var \SixLabors\ImageSharp\PointF
     * Gets the end point.
     */
    public $EndPoint;

    /**
     * Transforms the current LineSegment using specified matrix.
     * @param \System\Numerics\Matrix3x2 $matrix The matrix.
     * @return \SixLabors\ImageSharp\Drawing\CubicBezierLineSegment A line segment with the matrix applied to it.
     */
    public function Transform($matrix) {}

    /**
     * @return \SixLabors\ImageSharp\PointF
     */
    public function get_EndPoint() {}

}
