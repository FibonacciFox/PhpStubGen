<?php
declare(strict_types=1);

namespace System\Drawing;

/**
 * Stub generated from .NET type System.Drawing.TextureBrush
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class TextureBrush extends \System\Drawing\Brush
{
    /**
     * @var \System\Drawing\Image
     */
    public $Image;

    /**
     * @var \System\Drawing\Drawing2D\Matrix
     */
    public $Transform;

    /**
     * @var \System\Drawing\Drawing2D\WrapMode
     */
    public $WrapMode;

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
     * @param float $dx
     * @param float $dy
     * @return void
     */
    public function TranslateTransform($dx, $dy) {}

}
