<?php
declare(strict_types=1);

namespace System\Threading;

/**
 * Stub generated from .NET type System.Threading.Barrier
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class Barrier implements \System\IDisposable
{
    /**
     * @var int
     */
    public $ParticipantsRemaining;

    /**
     * @var int
     */
    public $ParticipantCount;

    /**
     * @var int
     */
    public $CurrentPhaseNumber;

    /**
     * @method void SignalAndWait(\System\Threading\CancellationToken $cancellationToken)
     * @method bool SignalAndWait(\System\TimeSpan $timeout)
     * @method bool SignalAndWait(\System\TimeSpan $timeout, \System\Threading\CancellationToken $cancellationToken)
     * @method bool SignalAndWait(int $millisecondsTimeout)
     * @method bool SignalAndWait(int $millisecondsTimeout, \System\Threading\CancellationToken $cancellationToken)
     */
    /**
     * @return int
     */
    public function AddParticipant() {}

    /**
     * @param int $participantCount
     * @return int
     */
    public function AddParticipants($participantCount) {}

    /**
     * @return void
     */
    public function RemoveParticipant() {}

    /**
     * @param int $participantCount
     * @return void
     */
    public function RemoveParticipants($participantCount) {}

    /**
     * @return void
     */
    public function SignalAndWait() {}

    /**
     * @return void
     */
    public function Dispose() {}

}
