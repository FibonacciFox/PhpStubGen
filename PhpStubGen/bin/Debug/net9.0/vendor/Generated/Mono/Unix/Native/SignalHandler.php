<?php
declare(strict_types=1);

namespace Mono\Unix\Native;

/**
 * Stub generated from .NET type Mono.Unix.Native.SignalHandler
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class SignalHandler extends \System\MulticastDelegate
{
    /**
     * @param int $signal
     * @return void
     */
    public function Invoke($signal) {}

    /**
     * @param int $signal
     * @param \System\AsyncCallback $callback
     * @param \System\Object $object
     * @return \System\IAsyncResult
     */
    public function BeginInvoke($signal, $callback, $object) {}

    /**
     * @param \System\IAsyncResult $result
     * @return void
     */
    public function EndInvoke($result) {}

}
