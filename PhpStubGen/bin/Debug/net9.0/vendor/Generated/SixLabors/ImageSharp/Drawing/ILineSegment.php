<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Drawing;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Drawing.ILineSegment
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a simple path segment
 */
interface ILineSegment
{
    /**
     * @property \SixLabors\ImageSharp\PointF $EndPoint Gets the end point.
     */
    /**
     * Transforms the current LineSegment using specified matrix.
     * @param \System\Numerics\Matrix3x2 $matrix The matrix.
     * @return \SixLabors\ImageSharp\Drawing\ILineSegment A line segment with the matrix applied to it.
     */
    public function Transform($matrix);

}
