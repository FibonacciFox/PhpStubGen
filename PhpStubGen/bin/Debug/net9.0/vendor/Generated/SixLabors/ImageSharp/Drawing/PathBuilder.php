<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Drawing;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Drawing.PathBuilder
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Allow you to derivatively build shapes and paths.
 */
class PathBuilder
{
    /**
     * @method \SixLabors\ImageSharp\Drawing\PathBuilder AddLine(float $x1, float $y1, float $x2, float $y2)
     * @method \SixLabors\ImageSharp\Drawing\PathBuilder AddBezier(\SixLabors\ImageSharp\PointF $startPoint, \SixLabors\ImageSharp\PointF $controlPoint1, \SixLabors\ImageSharp\PointF $controlPoint2, \SixLabors\ImageSharp\PointF $endPoint)
     */
    /**
     * Sets the translation to be applied to all items to follow being applied to the .
     * @param \System\Numerics\Matrix3x2 $translation The translation.
     * @return \SixLabors\ImageSharp\Drawing\PathBuilder The
     */
    public function SetTransform($translation) {}

    /**
     * Sets the origin all subsequent point should be relative to.
     * @param \SixLabors\ImageSharp\PointF $origin The origin.
     * @return \SixLabors\ImageSharp\Drawing\PathBuilder The
     */
    public function SetOrigin($origin) {}

    /**
     * Resets the translation to the default.
     * @return \SixLabors\ImageSharp\Drawing\PathBuilder The
     */
    public function ResetTransform() {}

    /**
     * Resets the origin to the default.
     * @return \SixLabors\ImageSharp\Drawing\PathBuilder The
     */
    public function ResetOrigin() {}

    /**
     * Adds the line connecting the current point to the new point.
     * @param \SixLabors\ImageSharp\PointF $start The start.
     * @param \SixLabors\ImageSharp\PointF $end The end.
     * @return \SixLabors\ImageSharp\Drawing\PathBuilder The
     */
    public function AddLine($start, $end) {}

    /**
     * Adds a series of line segments connecting the current point to the new points.
     * @param array $points The points.
     * @return \SixLabors\ImageSharp\Drawing\PathBuilder The
     */
    public function AddLines($points) {}

    /**
     * Adds the segment.
     * @param \SixLabors\ImageSharp\Drawing\ILineSegment $segment The segment.
     * @return \SixLabors\ImageSharp\Drawing\PathBuilder The
     */
    public function AddSegment($segment) {}

    /**
     * Adds a quadratic bezier curve to the current figure joining the last point to the endPoint.
     * @param \SixLabors\ImageSharp\PointF $startPoint The start point.
     * @param \SixLabors\ImageSharp\PointF $controlPoint The control point1.
     * @param \SixLabors\ImageSharp\PointF $endPoint The end point.
     * @return \SixLabors\ImageSharp\Drawing\PathBuilder The
     */
    public function AddBezier($startPoint, $controlPoint, $endPoint) {}

    /**
     * Starts a new figure but leaves the previous one open.
     * @return \SixLabors\ImageSharp\Drawing\PathBuilder The
     */
    public function StartFigure() {}

    /**
     * Closes the current figure.
     * @return \SixLabors\ImageSharp\Drawing\PathBuilder The
     */
    public function CloseFigure() {}

    /**
     * Closes the current figure.
     * @return \SixLabors\ImageSharp\Drawing\PathBuilder The
     */
    public function CloseAllFigures() {}

    /**
     * Builds a complex polygon fromn the current working set of working operations.
     * @return \SixLabors\ImageSharp\Drawing\IPath The current set of operations as a complex polygon
     */
    public function Build() {}

    /**
     * Resets this instance, clearing any drawn paths and reseting any transforms.
     * @return \SixLabors\ImageSharp\Drawing\PathBuilder The
     */
    public function Reset() {}

    /**
     * Clears all drawn paths, Leaving any applied transforms.
     * @return void
     */
    public function Clear() {}

}
