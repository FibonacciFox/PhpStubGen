<?php
declare(strict_types=1);

namespace Avalonia\X11;

/**
 * Stub generated from .NET type Avalonia.X11.SMLib.SmcSaveYourselfProc
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class SmcSaveYourselfProc extends \System\MulticastDelegate
{
    /**
     * @param \System\IntPtr $smcConn
     * @param \System\IntPtr $clientData
     * @param int $saveType
     * @param bool $shutdown
     * @param int $interactStyle
     * @param bool $fast
     * @return void
     */
    public function Invoke($smcConn, $clientData, $saveType, $shutdown, $interactStyle, $fast) {}

    /**
     * @param \System\IntPtr $smcConn
     * @param \System\IntPtr $clientData
     * @param int $saveType
     * @param bool $shutdown
     * @param int $interactStyle
     * @param bool $fast
     * @param \System\AsyncCallback $callback
     * @param \System\Object $object
     * @return \System\IAsyncResult
     */
    public function BeginInvoke($smcConn, $clientData, $saveType, $shutdown, $interactStyle, $fast, $callback, $object) {}

    /**
     * @param \System\IAsyncResult $result
     * @return void
     */
    public function EndInvoke($result) {}

}
