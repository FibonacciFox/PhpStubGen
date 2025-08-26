<?php
declare(strict_types=1);

namespace System\Drawing;

/**
 * Stub generated from .NET type System.Drawing.Pen
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class Pen extends \System\MarshalByRefObject implements \System\ICloneable, \System\IDisposable
{
    /**
     * @var \System\Drawing\Drawing2D\PenAlignment
     */
    public $Alignment;

    /**
     * @var \System\Drawing\Brush
     */
    public $Brush;

    /**
     * @var \System\Drawing\Color
     */
    public $Color;

    /**
     * @var array
     */
    public $CompoundArray;

    /**
     * @var \System\Drawing\Drawing2D\CustomLineCap
     */
    public $CustomEndCap;

    /**
     * @var \System\Drawing\Drawing2D\CustomLineCap
     */
    public $CustomStartCap;

    /**
     * @var \System\Drawing\Drawing2D\DashCap
     */
    public $DashCap;

    /**
     * @var float
     */
    public $DashOffset;

    /**
     * @var array
     */
    public $DashPattern;

    /**
     * @var \System\Drawing\Drawing2D\DashStyle
     */
    public $DashStyle;

    /**
     * @var \System\Drawing\Drawing2D\LineCap
     */
    public $EndCap;

    /**
     * @var \System\Drawing\Drawing2D\LineJoin
     */
    public $LineJoin;

    /**
     * @var float
     */
    public $MiterLimit;

    /**
     * @var \System\Drawing\Drawing2D\PenType
     */
    public $PenType;

    /**
     * @var \System\Drawing\Drawing2D\LineCap
     */
    public $StartCap;

    /**
     * @var \System\Drawing\Drawing2D\Matrix
     */
    public $Transform;

    /**
     * @var float
     */
    public $Width;

    /**
     * @method void MultiplyTransform(\System\Drawing\Drawing2D\Matrix $matrix, \System\Drawing\Drawing2D\MatrixOrder $order)
     * @method void RotateTransform(float $angle, \System\Drawing\Drawing2D\MatrixOrder $order)
     * @method void ScaleTransform(float $sx, float $sy, \System\Drawing\Drawing2D\MatrixOrder $order)
     * @method void TranslateTransform(float $dx, float $dy, \System\Drawing\Drawing2D\MatrixOrder $order)
     */
    /**
     * @return \System\Object
     */
    public function Clone() {}

    /**
     * @return void
     */
    public function Dispose() {}

    /**
     * @param \System\Drawing\Drawing2D\Matrix $matrix
     * @return void
     */
    public function MultiplyTransform($matrix) {}

    /**
     * @return void
     */
    public function ResetTransform() {}

    /**
     * @param float $angle
     * @return void
     */
    public function RotateTransform($angle) {}

    /**
     * @param float $sx
     * @param float $sy
     * @return void
     */
    public function ScaleTransform($sx, $sy) {}

    /**
     * @param \System\Drawing\Drawing2D\LineCap $startCap
     * @param \System\Drawing\Drawing2D\LineCap $endCap
     * @param \System\Drawing\Drawing2D\DashCap $dashCap
     * @return void
     */
    public function SetLineCap($startCap, $endCap, $dashCap) {}

    /**
     * @param float $dx
     * @param float $dy
     * @return void
     */
    public function TranslateTransform($dx, $dy) {}

}
