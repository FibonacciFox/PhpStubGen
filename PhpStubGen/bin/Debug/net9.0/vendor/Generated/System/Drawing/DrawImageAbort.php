<?php
declare(strict_types=1);

namespace System\Drawing;

/**
 * Stub generated from .NET type System.Drawing.Graphics.DrawImageAbort
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class DrawImageAbort extends \System\MulticastDelegate
{
    /**
     * @param \System\IntPtr $callbackdata
     * @return bool
     */
    public function Invoke($callbackdata) {}

    /**
     * @param \System\IntPtr $callbackdata
     * @param \System\AsyncCallback $callback
     * @param \System\Object $object
     * @return \System\IAsyncResult
     */
    public function BeginInvoke($callbackdata, $callback, $object) {}

    /**
     * @param \System\IAsyncResult $result
     * @return bool
     */
    public function EndInvoke($result) {}

}
