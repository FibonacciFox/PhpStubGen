<?php
declare(strict_types=1);

namespace Avalonia\X11;

/**
 * Stub generated from .NET type Avalonia.X11.ICELib.IceErrorHandler
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class IceErrorHandler extends \System\MulticastDelegate
{
    /**
     * @param \System\IntPtr $iceConn
     * @param bool $swap
     * @param int $offendingMinorOpcode
     * @param \System\UIntPtr $offendingSequence
     * @param int $errorClass
     * @param int $severity
     * @param \System\IntPtr $values
     * @return void
     */
    public function Invoke($iceConn, $swap, $offendingMinorOpcode, $offendingSequence, $errorClass, $severity, $values) {}

    /**
     * @param \System\IntPtr $iceConn
     * @param bool $swap
     * @param int $offendingMinorOpcode
     * @param \System\UIntPtr $offendingSequence
     * @param int $errorClass
     * @param int $severity
     * @param \System\IntPtr $values
     * @param \System\AsyncCallback $callback
     * @param \System\Object $object
     * @return \System\IAsyncResult
     */
    public function BeginInvoke($iceConn, $swap, $offendingMinorOpcode, $offendingSequence, $errorClass, $severity, $values, $callback, $object) {}

    /**
     * @param \System\IAsyncResult $result
     * @return void
     */
    public function EndInvoke($result) {}

}
