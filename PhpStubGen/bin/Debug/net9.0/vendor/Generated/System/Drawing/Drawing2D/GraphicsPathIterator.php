<?php
declare(strict_types=1);

namespace System\Drawing\Drawing2D;

/**
 * Stub generated from .NET type System.Drawing.Drawing2D.GraphicsPathIterator
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class GraphicsPathIterator extends \System\MarshalByRefObject implements \System\IDisposable
{
    /**
     * @var int
     */
    public $Count;

    /**
     * @var int
     */
    public $SubpathCount;

    /**
     * @return void
     */
    public function Dispose() {}

    /**
     * @return bool
     */
    public function HasCurve() {}

    /**
     * @param \System\Drawing\Drawing2D\GraphicsPath $path
     * @return int
     */
    public function NextMarker($path) {}

    /**
     * @return void
     */
    public function Rewind() {}

}
