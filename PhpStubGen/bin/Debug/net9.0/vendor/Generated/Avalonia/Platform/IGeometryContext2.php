<?php
declare(strict_types=1);

namespace Avalonia\Platform;

/**
 * Stub generated from .NET type Avalonia.Platform.IGeometryContext2
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface IGeometryContext2 extends \Avalonia\Platform\IGeometryContext
{
    /**
     * Draws a line to the specified point.
     * @param \Avalonia\Point $point The destination point.
     * @param bool $isStroked Whether the segment is stroked
     * @return void
     */
    public function LineTo($point, $isStroked);

    /**
     * Draws an arc to the specified point.
     * @param \Avalonia\Point $point The destination point.
     * @param \Avalonia\Size $size The radii of an oval whose perimeter is used to draw the angle.
     * @param float $rotationAngle The rotation angle (in radians) of the oval that specifies the curve.
     * @param bool $isLargeArc true to draw the arc greater than 180 degrees; otherwise, false.
     * @param \Avalonia\Media\SweepDirection $sweepDirection A value that indicates whether the arc is drawn in the Clockwise or Counterclockwise direction.
     * @param bool $isStroked Whether the segment is stroked
     * @return void
     */
    public function ArcTo($point, $size, $rotationAngle, $isLargeArc, $sweepDirection, $isStroked);

    /**
     * Draws a Bezier curve to the specified point.
     * @param \Avalonia\Point $controlPoint1 The first control point used to specify the shape of the curve.
     * @param \Avalonia\Point $controlPoint2 The second control point used to specify the shape of the curve.
     * @param \Avalonia\Point $endPoint The destination point for the end of the curve.
     * @param bool $isStroked Whether the segment is stroked
     * @return void
     */
    public function CubicBezierTo($controlPoint1, $controlPoint2, $endPoint, $isStroked);

    /**
     * Draws a quadratic Bezier curve to the specified point
     * @param \Avalonia\Point $controlPoint
     * @param \Avalonia\Point $endPoint DestinationPoint
     * @param bool $isStroked Whether the segment is stroked
     * @return void
     */
    public function QuadraticBezierTo($controlPoint, $endPoint, $isStroked);

}
