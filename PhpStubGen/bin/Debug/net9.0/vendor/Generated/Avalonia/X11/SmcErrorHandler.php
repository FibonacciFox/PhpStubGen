<?php
declare(strict_types=1);

namespace Avalonia\X11;

/**
 * Stub generated from .NET type Avalonia.X11.SMLib.SmcErrorHandler
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class SmcErrorHandler extends \System\MulticastDelegate
{
    /**
     * @param \System\IntPtr $smcConn
     * @param bool $swap
     * @param int $offendingMinorOpcode
     * @param \System\UIntPtr $offendingSequence
     * @param int $errorClass
     * @param int $severity
     * @param \System\IntPtr $values
     * @return void
     */
    public function Invoke($smcConn, $swap, $offendingMinorOpcode, $offendingSequence, $errorClass, $severity, $values) {}

    /**
     * @param \System\IntPtr $smcConn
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
    public function BeginInvoke($smcConn, $swap, $offendingMinorOpcode, $offendingSequence, $errorClass, $severity, $values, $callback, $object) {}

    /**
     * @param \System\IAsyncResult $result
     * @return void
     */
    public function EndInvoke($result) {}

}
