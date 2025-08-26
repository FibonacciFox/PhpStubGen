<?php
declare(strict_types=1);

namespace Avalonia\X11;

/**
 * Stub generated from .NET type Avalonia.X11.ICELib.IceIOErrorHandler
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class IceIOErrorHandler extends \System\MulticastDelegate
{
    /**
     * @param \System\IntPtr $iceConn
     * @return void
     */
    public function Invoke($iceConn) {}

    /**
     * @param \System\IntPtr $iceConn
     * @param \System\AsyncCallback $callback
     * @param \System\Object $object
     * @return \System\IAsyncResult
     */
    public function BeginInvoke($iceConn, $callback, $object) {}

    /**
     * @param \System\IAsyncResult $result
     * @return void
     */
    public function EndInvoke($result) {}

}
