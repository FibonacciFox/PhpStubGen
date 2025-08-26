<?php
declare(strict_types=1);

namespace System\Drawing\Drawing2D;

/**
 * Stub generated from .NET type System.Drawing.Drawing2D.GraphicsPath
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class GraphicsPath extends \System\MarshalByRefObject implements \System\ICloneable, \System\IDisposable
{
    /**
     * @var \System\Drawing\Drawing2D\FillMode
     */
    public $FillMode;

    /**
     * @var \System\Drawing\Drawing2D\PathData
     */
    public $PathData;

    /**
     * @var array
     */
    public $PathPoints;

    /**
     * @var array
     */
    public $PathTypes;

    /**
     * @var int
     */
    public $PointCount;

    /**
     * @method void AddArc(\System\Drawing\RectangleF $rect, float $startAngle, float $sweepAngle)
     * @method void AddArc(int $x, int $y, int $width, int $height, float $startAngle, float $sweepAngle)
     * @method void AddArc(float $x, float $y, float $width, float $height, float $startAngle, float $sweepAngle)
     * @method void AddBezier(\System\Drawing\PointF $pt1, \System\Drawing\PointF $pt2, \System\Drawing\PointF $pt3, \System\Drawing\PointF $pt4)
     * @method void AddBezier(int $x1, int $y1, int $x2, int $y2, int $x3, int $y3, int $x4, int $y4)
     * @method void AddBezier(float $x1, float $y1, float $x2, float $y2, float $x3, float $y3, float $x4, float $y4)
     * @method void AddBeziers(array $points)
     * @method void AddClosedCurve(array $points, float $tension)
     * @method void AddClosedCurve(array $points)
     * @method void AddClosedCurve(array $points, float $tension)
     * @method void AddCurve(array $points, int $offset, int $numberOfSegments, float $tension)
     * @method void AddCurve(array $points, float $tension)
     * @method void AddCurve(array $points)
     * @method void AddCurve(array $points, int $offset, int $numberOfSegments, float $tension)
     * @method void AddCurve(array $points, float $tension)
     * @method void AddEllipse(\System\Drawing\RectangleF $rect)
     * @method void AddEllipse(int $x, int $y, int $width, int $height)
     * @method void AddEllipse(float $x, float $y, float $width, float $height)
     * @method void AddLine(\System\Drawing\PointF $pt1, \System\Drawing\PointF $pt2)
     * @method void AddLine(int $x1, int $y1, int $x2, int $y2)
     * @method void AddLine(float $x1, float $y1, float $x2, float $y2)
     * @method void AddLines(array $points)
     * @method void AddPie(int $x, int $y, int $width, int $height, float $startAngle, float $sweepAngle)
     * @method void AddPie(float $x, float $y, float $width, float $height, float $startAngle, float $sweepAngle)
     * @method void AddPolygon(array $points)
     * @method void AddRectangle(\System\Drawing\RectangleF $rect)
     * @method void AddRectangles(array $rects)
     * @method void AddString(string $s, \System\Drawing\FontFamily $family, int $style, float $emSize, \System\Drawing\PointF $origin, \System\Drawing\StringFormat $format)
     * @method void AddString(string $s, \System\Drawing\FontFamily $family, int $style, float $emSize, \System\Drawing\Rectangle $layoutRect, \System\Drawing\StringFormat $format)
     * @method void AddString(string $s, \System\Drawing\FontFamily $family, int $style, float $emSize, \System\Drawing\RectangleF $layoutRect, \System\Drawing\StringFormat $format)
     * @method void Flatten(\System\Drawing\Drawing2D\Matrix $matrix)
     * @method void Flatten(\System\Drawing\Drawing2D\Matrix $matrix, float $flatness)
     * @method \System\Drawing\RectangleF GetBounds(\System\Drawing\Drawing2D\Matrix $matrix)
     * @method \System\Drawing\RectangleF GetBounds(\System\Drawing\Drawing2D\Matrix $matrix, \System\Drawing\Pen $pen)
     * @method bool IsOutlineVisible(\System\Drawing\Point $pt, \System\Drawing\Pen $pen, \System\Drawing\Graphics $graphics)
     * @method bool IsOutlineVisible(\System\Drawing\PointF $point, \System\Drawing\Pen $pen)
     * @method bool IsOutlineVisible(\System\Drawing\PointF $pt, \System\Drawing\Pen $pen, \System\Drawing\Graphics $graphics)
     * @method bool IsOutlineVisible(int $x, int $y, \System\Drawing\Pen $pen)
     * @method bool IsOutlineVisible(int $x, int $y, \System\Drawing\Pen $pen, \System\Drawing\Graphics $graphics)
     * @method bool IsOutlineVisible(float $x, float $y, \System\Drawing\Pen $pen)
     * @method bool IsOutlineVisible(float $x, float $y, \System\Drawing\Pen $pen, \System\Drawing\Graphics $graphics)
     * @method bool IsVisible(\System\Drawing\Point $pt, \System\Drawing\Graphics $graphics)
     * @method bool IsVisible(\System\Drawing\PointF $point)
     * @method bool IsVisible(\System\Drawing\PointF $pt, \System\Drawing\Graphics $graphics)
     * @method bool IsVisible(int $x, int $y)
     * @method bool IsVisible(int $x, int $y, \System\Drawing\Graphics $graphics)
     * @method bool IsVisible(float $x, float $y)
     * @method bool IsVisible(float $x, float $y, \System\Drawing\Graphics $graphics)
     * @method void Warp(array $destPoints, \System\Drawing\RectangleF $srcRect, \System\Drawing\Drawing2D\Matrix $matrix)
     * @method void Warp(array $destPoints, \System\Drawing\RectangleF $srcRect, \System\Drawing\Drawing2D\Matrix $matrix, \System\Drawing\Drawing2D\WarpMode $warpMode)
     * @method void Warp(array $destPoints, \System\Drawing\RectangleF $srcRect, \System\Drawing\Drawing2D\Matrix $matrix, \System\Drawing\Drawing2D\WarpMode $warpMode, float $flatness)
     * @method void Widen(\System\Drawing\Pen $pen, \System\Drawing\Drawing2D\Matrix $matrix)
     * @method void Widen(\System\Drawing\Pen $pen, \System\Drawing\Drawing2D\Matrix $matrix, float $flatness)
     */
    /**
     * @param \System\Drawing\Rectangle $rect
     * @param float $startAngle
     * @param float $sweepAngle
     * @return void
     */
    public function AddArc($rect, $startAngle, $sweepAngle) {}

    /**
     * @param \System\Drawing\Point $pt1
     * @param \System\Drawing\Point $pt2
     * @param \System\Drawing\Point $pt3
     * @param \System\Drawing\Point $pt4
     * @return void
     */
    public function AddBezier($pt1, $pt2, $pt3, $pt4) {}

    /**
     * @param array $points
     * @return void
     */
    public function AddBeziers($points) {}

    /**
     * @param array $points
     * @return void
     */
    public function AddClosedCurve($points) {}

    /**
     * @param array $points
     * @return void
     */
    public function AddCurve($points) {}

    /**
     * @param \System\Drawing\Rectangle $rect
     * @return void
     */
    public function AddEllipse($rect) {}

    /**
     * @param \System\Drawing\Point $pt1
     * @param \System\Drawing\Point $pt2
     * @return void
     */
    public function AddLine($pt1, $pt2) {}

    /**
     * @param array $points
     * @return void
     */
    public function AddLines($points) {}

    /**
     * @param \System\Drawing\Drawing2D\GraphicsPath $addingPath
     * @param bool $connect
     * @return void
     */
    public function AddPath($addingPath, $connect) {}

    /**
     * @param \System\Drawing\Rectangle $rect
     * @param float $startAngle
     * @param float $sweepAngle
     * @return void
     */
    public function AddPie($rect, $startAngle, $sweepAngle) {}

    /**
     * @param array $points
     * @return void
     */
    public function AddPolygon($points) {}

    /**
     * @param \System\Drawing\Rectangle $rect
     * @return void
     */
    public function AddRectangle($rect) {}

    /**
     * @param array $rects
     * @return void
     */
    public function AddRectangles($rects) {}

    /**
     * @param string $s
     * @param \System\Drawing\FontFamily $family
     * @param int $style
     * @param float $emSize
     * @param \System\Drawing\Point $origin
     * @param \System\Drawing\StringFormat $format
     * @return void
     */
    public function AddString($s, $family, $style, $emSize, $origin, $format) {}

    /**
     * @return void
     */
    public function ClearMarkers() {}

    /**
     * @return \System\Object
     */
    public function Clone() {}

    /**
     * @return void
     */
    public function CloseAllFigures() {}

    /**
     * @return void
     */
    public function CloseFigure() {}

    /**
     * @return void
     */
    public function Dispose() {}

    /**
     * @return void
     */
    public function Flatten() {}

    /**
     * @return \System\Drawing\RectangleF
     */
    public function GetBounds() {}

    /**
     * @return \System\Drawing\PointF
     */
    public function GetLastPoint() {}

    /**
     * @param \System\Drawing\Point $point
     * @param \System\Drawing\Pen $pen
     * @return bool
     */
    public function IsOutlineVisible($point, $pen) {}

    /**
     * @param \System\Drawing\Point $point
     * @return bool
     */
    public function IsVisible($point) {}

    /**
     * @return void
     */
    public function Reset() {}

    /**
     * @return void
     */
    public function Reverse() {}

    /**
     * @return void
     */
    public function SetMarkers() {}

    /**
     * @return void
     */
    public function StartFigure() {}

    /**
     * @param \System\Drawing\Drawing2D\Matrix $matrix
     * @return void
     */
    public function Transform($matrix) {}

    /**
     * @param array $destPoints
     * @param \System\Drawing\RectangleF $srcRect
     * @return void
     */
    public function Warp($destPoints, $srcRect) {}

    /**
     * @param \System\Drawing\Pen $pen
     * @return void
     */
    public function Widen($pen) {}

}
