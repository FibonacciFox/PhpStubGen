<?php
declare(strict_types=1);

namespace Mono\Posix;

/**
 * Stub generated from .NET type Mono.Posix.Syscall.sighandler_t
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class sighandler_t extends \System\MulticastDelegate
{
    /**
     * @param int $v
     * @return void
     */
    public function Invoke($v) {}

    /**
     * @param int $v
     * @param \System\AsyncCallback $callback
     * @param \System\Object $object
     * @return \System\IAsyncResult
     */
    public function BeginInvoke($v, $callback, $object) {}

    /**
     * @param \System\IAsyncResult $result
     * @return void
     */
    public function EndInvoke($result) {}

}
