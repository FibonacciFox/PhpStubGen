<?php
declare(strict_types=1);

namespace System\Threading;

/**
 * Stub generated from .NET type System.Threading.WaitHandle
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class WaitHandle extends \System\MarshalByRefObject implements \System\IDisposable
{
    /**
     * @var \System\IntPtr
     */
    public $Handle;

    /**
     * @var \Microsoft\Win32\SafeHandles\SafeWaitHandle
     */
    public $SafeWaitHandle;

    /**
     * @method bool WaitOne(int $millisecondsTimeout)
     * @method bool WaitOne(\System\TimeSpan $timeout)
     * @method bool WaitOne(int $millisecondsTimeout, bool $exitContext)
     * @method bool WaitOne(\System\TimeSpan $timeout, bool $exitContext)
     * @method bool WaitAll(array $waitHandles, int $millisecondsTimeout)
     * @method bool WaitAll(array $waitHandles, \System\TimeSpan $timeout)
     * @method bool WaitAll(array $waitHandles, int $millisecondsTimeout, bool $exitContext)
     * @method bool WaitAll(array $waitHandles, \System\TimeSpan $timeout, bool $exitContext)
     * @method int WaitAny(array $waitHandles, int $millisecondsTimeout)
     * @method int WaitAny(array $waitHandles, \System\TimeSpan $timeout)
     * @method int WaitAny(array $waitHandles, int $millisecondsTimeout, bool $exitContext)
     * @method int WaitAny(array $waitHandles, \System\TimeSpan $timeout, bool $exitContext)
     * @method bool SignalAndWait(\System\Threading\WaitHandle $toSignal, \System\Threading\WaitHandle $toWaitOn, \System\TimeSpan $timeout, bool $exitContext)
     * @method bool SignalAndWait(\System\Threading\WaitHandle $toSignal, \System\Threading\WaitHandle $toWaitOn, int $millisecondsTimeout, bool $exitContext)
     */
    /**
     * @return void
     */
    public function Close() {}

    /**
     * @return void
     */
    public function Dispose() {}

    /**
     * @return bool
     */
    public function WaitOne() {}

    /**
     * @param array $waitHandles
     * @return bool
     */
    public static function WaitAll($waitHandles) {}

    /**
     * @param array $waitHandles
     * @return int
     */
    public static function WaitAny($waitHandles) {}

    /**
     * @param \System\Threading\WaitHandle $toSignal
     * @param \System\Threading\WaitHandle $toWaitOn
     * @return bool
     */
    public static function SignalAndWait($toSignal, $toWaitOn) {}

}
