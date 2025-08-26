<?php
declare(strict_types=1);

namespace System\Data\SqlClient;

/**
 * Stub generated from .NET type System.Data.SqlClient.SqlTransaction
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a Transact-SQL transaction to be made in a SQL Server database. This class cannot be inherited.
 */
class SqlTransaction extends \System\Data\Common\DbTransaction
{
    /**
     * @var \System\Data\SqlClient\SqlConnection
     * Gets the  object associated with the transaction, or  if the transaction is no longer valid.
     */
    public $Connection;

    /**
     * @var \System\Data\IsolationLevel
     * Specifies the  for this transaction.
     */
    public $IsolationLevel;

    /**
     * @method void Rollback(string $transactionName)
     */
    /**
     * Commits the database transaction.
     * @return void
     */
    public function Commit() {}

    /**
     * Rolls back a transaction from a pending state.
     * @return void
     */
    public function Rollback() {}

    /**
     * Creates a savepoint in the transaction that can be used to roll back a part of the transaction, and specifies the savepoint name.
     * @param string $savePointName The name of the savepoint.
     * @return void
     */
    public function Save($savePointName) {}

}
