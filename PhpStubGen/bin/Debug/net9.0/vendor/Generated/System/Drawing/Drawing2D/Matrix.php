<?php
declare(strict_types=1);

namespace System\Drawing\Drawing2D;

/**
 * Stub generated from .NET type System.Drawing.Drawing2D.Matrix
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class Matrix extends \System\MarshalByRefObject implements \System\IDisposable
{
    /**
     * @var array
     */
    public $Elements;

    /**
     * @var bool
     */
    public $IsIdentity;

    /**
     * @var bool
     */
    public $IsInvertible;

    /**
     * @var float
     */
    public $OffsetX;

    /**
     * @var float
     */
    public $OffsetY;

    /**
     * @method void Multiply(\System\Drawing\Drawing2D\Matrix $matrix, \System\Drawing\Drawing2D\MatrixOrder $order)
     * @method void Rotate(float $angle, \System\Drawing\Drawing2D\MatrixOrder $order)
     * @method void RotateAt(float $angle, \System\Drawing\PointF $point, \System\Drawing\Drawing2D\MatrixOrder $order)
     * @method void Scale(float $scaleX, float $scaleY, \System\Drawing\Drawing2D\MatrixOrder $order)
     * @method void Shear(float $shearX, float $shearY, \System\Drawing\Drawing2D\MatrixOrder $order)
     * @method void TransformPoints(array $pts)
     * @method void TransformVectors(array $pts)
     * @method void Translate(float $offsetX, float $offsetY, \System\Drawing\Drawing2D\MatrixOrder $order)
     */
    /**
     * @return \System\Drawing\Drawing2D\Matrix
     */
    public function Clone() {}

    /**
     * @return void
     */
    public function Dispose() {}

    /**
     * @param \System\Object $obj
     * @return bool
     */
    public function Equals($obj) {}

    /**
     * @return int
     */
    public function GetHashCode() {}

    /**
     * @return void
     */
    public function Invert() {}

    /**
     * @param \System\Drawing\Drawing2D\Matrix $matrix
     * @return void
     */
    public function Multiply($matrix) {}

    /**
     * @return void
     */
    public function Reset() {}

    /**
     * @param float $angle
     * @return void
     */
    public function Rotate($angle) {}

    /**
     * @param float $angle
     * @param \System\Drawing\PointF $point
     * @return void
     */
    public function RotateAt($angle, $point) {}

    /**
     * @param float $scaleX
     * @param float $scaleY
     * @return void
     */
    public function Scale($scaleX, $scaleY) {}

    /**
     * @param float $shearX
     * @param float $shearY
     * @return void
     */
    public function Shear($shearX, $shearY) {}

    /**
     * @param array $pts
     * @return void
     */
    public function TransformPoints($pts) {}

    /**
     * @param array $pts
     * @return void
     */
    public function TransformVectors($pts) {}

    /**
     * @param float $offsetX
     * @param float $offsetY
     * @return void
     */
    public function Translate($offsetX, $offsetY) {}

    /**
     * @param array $pts
     * @return void
     */
    public function VectorTransformPoints($pts) {}

}
