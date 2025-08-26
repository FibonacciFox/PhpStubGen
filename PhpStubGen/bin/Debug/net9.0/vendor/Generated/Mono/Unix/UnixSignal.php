<?php
declare(strict_types=1);

namespace Mono\Unix;

/**
 * Stub generated from .NET type Mono.Unix.UnixSignal
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class UnixSignal extends \System\Threading\WaitHandle
{
    /**
     * @var \Mono\Unix\Native\Signum
     */
    public $Signum;

    /**
     * @var \Mono\Unix\Native\RealTimeSignum
     */
    public $RealTimeSignum;

    /**
     * @var bool
     */
    public $IsRealTimeSignal;

    /**
     * @var bool
     */
    public $IsSet;

    /**
     * @var int
     */
    public $Count;

    /**
     * @method bool WaitOne(\System\TimeSpan $timeout, bool $exitContext)
     * @method bool WaitOne(int $millisecondsTimeout, bool $exitContext)
     * @method int WaitAny(array $signals, \System\TimeSpan $timeout)
     * @method int WaitAny(array $signals, int $millisecondsTimeout)
     */
    /**
     * @return bool
     */
    public function Reset() {}

    /**
     * @return bool
     */
    public function WaitOne() {}

    /**
     * @param array $signals
     * @return int
     */
    public static function WaitAny($signals) {}

}
