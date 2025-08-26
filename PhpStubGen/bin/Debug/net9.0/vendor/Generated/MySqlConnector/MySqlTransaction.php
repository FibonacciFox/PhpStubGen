<?php
declare(strict_types=1);

namespace MySqlConnector;

/**
 * Stub generated from .NET type MySqlConnector.MySqlTransaction
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * represents an in-progress transaction on a MySQL Server.
 */
class MySqlTransaction extends \System\Data\Common\DbTransaction
{
    /**
     * @var \MySqlConnector\MySqlConnection
     * Gets the  that this transaction is associated with.
     */
    public $Connection;

    /**
     * @var \System\Data\IsolationLevel
     * Gets the  of this transaction. This value is set from or any other overload that specifies an .
     */
    public $IsolationLevel;

    /**
     * @method void Rollback(string $savepointName)
     * @method \System\Threading\Tasks\Task RollbackAsync(string $savepointName, \System\Threading\CancellationToken $cancellationToken)
     */
    /**
     * Commits the database transaction.
     * @return void
     */
    public function Commit() {}

    /**
     * Asynchronously commits the database transaction.
     * @param \System\Threading\CancellationToken $cancellationToken A token to cancel the asynchronous operation.
     * @return \System\Threading\Tasks\Task A  representing the asynchronous operation.
     */
    public function CommitAsync($cancellationToken = null) {}

    /**
     * Rolls back the database transaction.
     * @return void
     */
    public function Rollback() {}

    /**
     * Asynchronously rolls back the database transaction.
     * @param \System\Threading\CancellationToken $cancellationToken A token to cancel the asynchronous operation.
     * @return \System\Threading\Tasks\Task A  representing the asynchronous operation.
     */
    public function RollbackAsync($cancellationToken = null) {}

    /**
     * Removes the named transaction savepoint with the specified . No commit or rollback occurs.
     * @param string $savepointName The savepoint name.
     * @return void
     */
    public function Release($savepointName) {}

    /**
     * Asynchronously removes the named transaction savepoint with the specified . No commit or rollback occurs.
     * @param string $savepointName The savepoint name.
     * @param \System\Threading\CancellationToken $cancellationToken A token to cancel the asynchronous operation.
     * @return \System\Threading\Tasks\Task A  representing the asynchronous operation.
     */
    public function ReleaseAsync($savepointName, $cancellationToken = null) {}

    /**
     * Sets a named transaction savepoint with the specified . If the current transaction already has a savepoint with the same name, the old savepoint is deleted and a new one is set.
     * @param string $savepointName The savepoint name.
     * @return void
     */
    public function Save($savepointName) {}

    /**
     * Asynchronously sets a named transaction savepoint with the specified . If the current transaction already has a savepoint with the same name, the old savepoint is deleted and a new one is set.
     * @param string $savepointName The savepoint name.
     * @param \System\Threading\CancellationToken $cancellationToken A token to cancel the asynchronous operation.
     * @return \System\Threading\Tasks\Task A  representing the asynchronous operation.
     */
    public function SaveAsync($savepointName, $cancellationToken = null) {}

    /**
     * Asynchronously releases any resources associated with this transaction. If it was not committed, it will be rolled back.
     * @return \System\Threading\Tasks\ValueTask A  representing the asynchronous operation.
     */
    public function DisposeAsync() {}

}
