<?php
declare(strict_types=1);

namespace System\Threading;

/**
 * Stub generated from .NET type System.Threading.ReaderWriterLock
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class ReaderWriterLock extends \System\Runtime\ConstrainedExecution\CriticalFinalizerObject
{
    /**
     * @var bool
     */
    public $IsReaderLockHeld;

    /**
     * @var bool
     */
    public $IsWriterLockHeld;

    /**
     * @var int
     */
    public $WriterSeqNum;

    /**
     * @method void AcquireReaderLock(\System\TimeSpan $timeout)
     * @method void AcquireWriterLock(\System\TimeSpan $timeout)
     * @method \System\Threading\LockCookie UpgradeToWriterLock(\System\TimeSpan $timeout)
     */
    /**
     * @param int $seqNum
     * @return bool
     */
    public function AnyWritersSince($seqNum) {}

    /**
     * @param int $millisecondsTimeout
     * @return void
     */
    public function AcquireReaderLock($millisecondsTimeout) {}

    /**
     * @param int $millisecondsTimeout
     * @return void
     */
    public function AcquireWriterLock($millisecondsTimeout) {}

    /**
     * @return void
     */
    public function ReleaseReaderLock() {}

    /**
     * @return void
     */
    public function ReleaseWriterLock() {}

    /**
     * @param int $millisecondsTimeout
     * @return \System\Threading\LockCookie
     */
    public function UpgradeToWriterLock($millisecondsTimeout) {}

    /**
     * @return \System\Threading\LockCookie
     */
    public function ReleaseLock() {}

}
