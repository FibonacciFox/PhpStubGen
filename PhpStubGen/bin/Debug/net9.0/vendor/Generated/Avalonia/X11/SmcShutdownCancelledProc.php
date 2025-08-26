<?php
declare(strict_types=1);

namespace Avalonia\X11;

/**
 * Stub generated from .NET type Avalonia.X11.SMLib.SmcShutdownCancelledProc
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class SmcShutdownCancelledProc extends \System\MulticastDelegate
{
    /**
     * @param \System\IntPtr $smcConn
     * @param \System\IntPtr $clientData
     * @return void
     */
    public function Invoke($smcConn, $clientData) {}

    /**
     * @param \System\IntPtr $smcConn
     * @param \System\IntPtr $clientData
     * @param \System\AsyncCallback $callback
     * @param \System\Object $object
     * @return \System\IAsyncResult
     */
    public function BeginInvoke($smcConn, $clientData, $callback, $object) {}

    /**
     * @param \System\IAsyncResult $result
     * @return void
     */
    public function EndInvoke($result) {}

}
