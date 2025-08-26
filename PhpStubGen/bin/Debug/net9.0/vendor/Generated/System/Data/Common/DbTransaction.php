<?php
declare(strict_types=1);

namespace System\Data\Common;

/**
 * Stub generated from .NET type System.Data.Common.DbTransaction
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class DbTransaction extends \System\MarshalByRefObject implements \System\Data\IDbTransaction, \System\IAsyncDisposable
{
    /**
     * @var \System\Data\Common\DbConnection
     */
    public $Connection;

    /**
     * @var \System\Data\IsolationLevel
     */
    public $IsolationLevel;

    /**
     * @var bool
     */
    public $SupportsSavepoints;

    /**
     * @method void Rollback(string $savepointName)
     * @method \System\Threading\Tasks\Task RollbackAsync(string $savepointName, \System\Threading\CancellationToken $cancellationToken)
     */
    /**
     * @return void
     */
    public function Commit() {}

    /**
     * @param \System\Threading\CancellationToken $cancellationToken
     * @return \System\Threading\Tasks\Task
     */
    public function CommitAsync($cancellationToken = null) {}

    /**
     * @return void
     */
    public function Dispose() {}

    /**
     * @return \System\Threading\Tasks\ValueTask
     */
    public function DisposeAsync() {}

    /**
     * @return void
     */
    public function Rollback() {}

    /**
     * @param \System\Threading\CancellationToken $cancellationToken
     * @return \System\Threading\Tasks\Task
     */
    public function RollbackAsync($cancellationToken = null) {}

    /**
     * @param string $savepointName
     * @param \System\Threading\CancellationToken $cancellationToken
     * @return \System\Threading\Tasks\Task
     */
    public function SaveAsync($savepointName, $cancellationToken = null) {}

    /**
     * @param string $savepointName
     * @param \System\Threading\CancellationToken $cancellationToken
     * @return \System\Threading\Tasks\Task
     */
    public function ReleaseAsync($savepointName, $cancellationToken = null) {}

    /**
     * @param string $savepointName
     * @return void
     */
    public function Save($savepointName) {}

    /**
     * @param string $savepointName
     * @return void
     */
    public function Release($savepointName) {}

    /**
     * @return \System\Data\IDbConnection
     */
    public function get_Connection() {}

    /**
     * @return \System\Data\IsolationLevel
     */
    public function get_IsolationLevel() {}

}
