<?php
declare(strict_types=1);

namespace System\Threading;

/**
 * Stub generated from .NET type System.Threading.SynchronizationContext
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class SynchronizationContext
{
    /**
     * @var \System\Threading\SynchronizationContext
     */
    public static $Current;

    /**
     * @return bool
     */
    public function IsWaitNotificationRequired() {}

    /**
     * @param \System\Threading\SendOrPostCallback $d
     * @param \System\Object $state
     * @return void
     */
    public function Send($d, $state) {}

    /**
     * @param \System\Threading\SendOrPostCallback $d
     * @param \System\Object $state
     * @return void
     */
    public function Post($d, $state) {}

    /**
     * @return void
     */
    public function OperationStarted() {}

    /**
     * @return void
     */
    public function OperationCompleted() {}

    /**
     * @param array $waitHandles
     * @param bool $waitAll
     * @param int $millisecondsTimeout
     * @return int
     */
    public function Wait($waitHandles, $waitAll, $millisecondsTimeout) {}

    /**
     * @param \System\Threading\SynchronizationContext $syncContext
     * @return void
     */
    public static function SetSynchronizationContext($syncContext) {}

    /**
     * @return \System\Threading\SynchronizationContext
     */
    public function CreateCopy() {}

}
