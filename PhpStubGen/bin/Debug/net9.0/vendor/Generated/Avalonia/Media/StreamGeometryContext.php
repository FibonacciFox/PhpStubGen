<?php
declare(strict_types=1);

namespace Avalonia\Media;

/**
 * Stub generated from .NET type Avalonia.Media.StreamGeometryContext
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Describes a geometry using drawing commands.
 */
class StreamGeometryContext implements \Avalonia\Platform\IGeometryContext2
{
    /**
     * @method void ArcTo(\Avalonia\Point $point, \Avalonia\Size $size, float $rotationAngle, bool $isLargeArc, \Avalonia\Media\SweepDirection $sweepDirection, bool $isStroked)
     * @method void CubicBezierTo(\Avalonia\Point $controlPoint1, \Avalonia\Point $controlPoint2, \Avalonia\Point $endPoint, bool $isStroked)
     * @method void QuadraticBezierTo(\Avalonia\Point $controlPoint, \Avalonia\Point $endPoint, bool $isStroked)
     * @method void LineTo(\Avalonia\Point $point, bool $isStroked)
     */
    /**
     * Sets path's winding rule (default is EvenOdd). You should call this method before any calls to BeginFigure. If you wonder why, ask Direct2D guys about their design decisions.
     * @param \Avalonia\Media\FillRule $fillRule
     * @return void
     */
    public function SetFillRule($fillRule) {}

    /**
     * @param \Avalonia\Point $point
     * @param \Avalonia\Size $size
     * @param float $rotationAngle
     * @param bool $isLargeArc
     * @param \Avalonia\Media\SweepDirection $sweepDirection
     * @return void
     */
    public function ArcTo($point, $size, $rotationAngle, $isLargeArc, $sweepDirection) {}

    /**
     * Draws an arc to the specified point using polylines, quadratic or cubic Bezier curves Significantly more precise when drawing elliptic arcs with extreme width:height ratios.
     * @param \Avalonia\Point $point The destination point.
     * @param \Avalonia\Size $size The radii of an oval whose perimeter is used to draw the angle.
     * @param float $rotationAngle The rotation angle (in radians) of the oval that specifies the curve.
     * @param bool $isLargeArc true to draw the arc greater than 180 degrees; otherwise, false.
     * @param \Avalonia\Media\SweepDirection $sweepDirection A value that indicates whether the arc is drawn in the Clockwise or Counterclockwise direction.
     * @return void
     */
    public function PreciseArcTo($point, $size, $rotationAngle, $isLargeArc, $sweepDirection) {}

    /**
     * @param \Avalonia\Point $startPoint
     * @param bool $isFilled
     * @return void
     */
    public function BeginFigure($startPoint, $isFilled) {}

    /**
     * @param \Avalonia\Point $controlPoint1
     * @param \Avalonia\Point $controlPoint2
     * @param \Avalonia\Point $endPoint
     * @return void
     */
    public function CubicBezierTo($controlPoint1, $controlPoint2, $endPoint) {}

    /**
     * @param \Avalonia\Point $controlPoint
     * @param \Avalonia\Point $endPoint
     * @return void
     */
    public function QuadraticBezierTo($controlPoint, $endPoint) {}

    /**
     * @param \Avalonia\Point $endPoint
     * @return void
     */
    public function LineTo($endPoint) {}

    /**
     * @param bool $isClosed
     * @return void
     */
    public function EndFigure($isClosed) {}

    /**
     * Finishes the drawing session.
     * @return void
     */
    public function Dispose() {}

}
