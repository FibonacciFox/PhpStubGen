<?php
declare(strict_types=1);

namespace System\Threading;

/**
 * Stub generated from .NET type System.Threading.HostExecutionContextManager
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class HostExecutionContextManager
{
    /**
     * @return \System\Threading\HostExecutionContext
     */
    public function Capture() {}

    /**
     * @param \System\Threading\HostExecutionContext $hostExecutionContext
     * @return \System\Object
     */
    public function SetHostExecutionContext($hostExecutionContext) {}

    /**
     * @param \System\Object $previousState
     * @return void
     */
    public function Revert($previousState) {}

}
