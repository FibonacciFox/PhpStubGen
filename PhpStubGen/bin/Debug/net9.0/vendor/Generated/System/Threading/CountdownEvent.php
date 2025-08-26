<?php
declare(strict_types=1);

namespace System\Threading;

/**
 * Stub generated from .NET type System.Threading.CountdownEvent
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class CountdownEvent implements \System\IDisposable
{
    /**
     * @var int
     */
    public $CurrentCount;

    /**
     * @var int
     */
    public $InitialCount;

    /**
     * @var bool
     */
    public $IsSet;

    /**
     * @var \System\Threading\WaitHandle
     */
    public $WaitHandle;

    /**
     * @method bool Signal(int $signalCount)
     * @method void AddCount(int $signalCount)
     * @method bool TryAddCount(int $signalCount)
     * @method void Reset(int $count)
     * @method void Wait(\System\Threading\CancellationToken $cancellationToken)
     * @method bool Wait(\System\TimeSpan $timeout)
     * @method bool Wait(\System\TimeSpan $timeout, \System\Threading\CancellationToken $cancellationToken)
     * @method bool Wait(int $millisecondsTimeout)
     * @method bool Wait(int $millisecondsTimeout, \System\Threading\CancellationToken $cancellationToken)
     */
    /**
     * @return void
     */
    public function Dispose() {}

    /**
     * @return bool
     */
    public function Signal() {}

    /**
     * @return void
     */
    public function AddCount() {}

    /**
     * @return bool
     */
    public function TryAddCount() {}

    /**
     * @return void
     */
    public function Reset() {}

    /**
     * @return void
     */
    public function Wait() {}

}
