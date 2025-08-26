<?php
declare(strict_types=1);

namespace Avalonia\Platform;

/**
 * Stub generated from .NET type Avalonia.Platform.IGeometryContext
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Describes a geometry using drawing commands.
 */
interface IGeometryContext extends \System\IDisposable
{
    /**
     * Draws an arc to the specified point.
     * @param \Avalonia\Point $point The destination point.
     * @param \Avalonia\Size $size The radii of an oval whose perimeter is used to draw the angle.
     * @param float $rotationAngle The rotation angle (in radians) of the oval that specifies the curve.
     * @param bool $isLargeArc true to draw the arc greater than 180 degrees; otherwise, false.
     * @param \Avalonia\Media\SweepDirection $sweepDirection A value that indicates whether the arc is drawn in the Clockwise or Counterclockwise direction.
     * @return void
     */
    public function ArcTo($point, $size, $rotationAngle, $isLargeArc, $sweepDirection);

    /**
     * Begins a new figure.
     * @param \Avalonia\Point $startPoint The starting point for the figure.
     * @param bool $isFilled Whether the figure is filled.
     * @return void
     */
    public function BeginFigure($startPoint, $isFilled = null);

    /**
     * Draws a Bezier curve to the specified point.
     * @param \Avalonia\Point $controlPoint1 The first control point used to specify the shape of the curve.
     * @param \Avalonia\Point $controlPoint2 The second control point used to specify the shape of the curve.
     * @param \Avalonia\Point $endPoint The destination point for the end of the curve.
     * @return void
     */
    public function CubicBezierTo($controlPoint1, $controlPoint2, $endPoint);

    /**
     * Draws a quadratic Bezier curve to the specified point
     * @param \Avalonia\Point $controlPoint
     * @param \Avalonia\Point $endPoint DestinationPoint
     * @return void
     */
    public function QuadraticBezierTo($controlPoint, $endPoint);

    /**
     * Draws a line to the specified point.
     * @param \Avalonia\Point $endPoint The destination point.
     * @return void
     */
    public function LineTo($endPoint);

    /**
     * Ends the figure started by .
     * @param bool $isClosed Whether the figure is closed.
     * @return void
     */
    public function EndFigure($isClosed);

    /**
     * Sets path's winding rule (default is EvenOdd). You should call this method before any calls to BeginFigure.
     * @param \Avalonia\Media\FillRule $fillRule
     * @return void
     */
    public function SetFillRule($fillRule);

}
