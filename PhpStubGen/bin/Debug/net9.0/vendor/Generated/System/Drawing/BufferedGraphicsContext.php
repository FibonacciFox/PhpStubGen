<?php
declare(strict_types=1);

namespace System\Drawing;

/**
 * Stub generated from .NET type System.Drawing.BufferedGraphicsContext
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class BufferedGraphicsContext implements \System\IDisposable
{
    /**
     * @var \System\Drawing\Size
     */
    public $MaximumBuffer;

    /**
     * @method \System\Drawing\BufferedGraphics Allocate(\System\IntPtr $targetDC, \System\Drawing\Rectangle $targetRectangle)
     */
    /**
     * @param \System\Drawing\Graphics $targetGraphics
     * @param \System\Drawing\Rectangle $targetRectangle
     * @return \System\Drawing\BufferedGraphics
     */
    public function Allocate($targetGraphics, $targetRectangle) {}

    /**
     * @return void
     */
    public function Dispose() {}

    /**
     * @return void
     */
    public function Invalidate() {}

}
