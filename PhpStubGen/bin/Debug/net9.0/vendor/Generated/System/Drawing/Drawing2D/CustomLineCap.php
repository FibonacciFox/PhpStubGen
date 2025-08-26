<?php
declare(strict_types=1);

namespace System\Drawing\Drawing2D;

/**
 * Stub generated from .NET type System.Drawing.Drawing2D.CustomLineCap
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class CustomLineCap extends \System\MarshalByRefObject implements \System\ICloneable, \System\IDisposable
{
    /**
     * @var \System\Drawing\Drawing2D\LineCap
     */
    public $BaseCap;

    /**
     * @var float
     */
    public $BaseInset;

    /**
     * @var \System\Drawing\Drawing2D\LineJoin
     */
    public $StrokeJoin;

    /**
     * @var float
     */
    public $WidthScale;

    /**
     * @return \System\Object
     */
    public function Clone() {}

    /**
     * @return void
     */
    public function Dispose() {}

    /**
     * @param \System\Drawing\Drawing2D\LineCap $startCap
     * @param \System\Drawing\Drawing2D\LineCap $endCap
     * @return void
     */
    public function SetStrokeCaps($startCap, $endCap) {}

}
