<?php
declare(strict_types=1);

namespace Avalonia\Visuals\Platform;

/**
 * Stub generated from .NET type Avalonia.Visuals.Platform.PathGeometryContext
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class PathGeometryContext implements \Avalonia\Platform\IGeometryContext
{
    /**
     * @return void
     */
    public function Dispose() {}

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
     * @param \Avalonia\Media\FillRule $fillRule
     * @return void
     */
    public function SetFillRule($fillRule) {}

}
