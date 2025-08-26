<?php
declare(strict_types=1);

namespace System\Data\Common;

/**
 * Stub generated from .NET type System.Data.Common.DbConnection
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class DbConnection extends \System\ComponentModel\Component implements \System\Data\IDbConnection, \System\IAsyncDisposable
{
    /**
     * @var string
     */
    public $ConnectionString;

    /**
     * @var int
     */
    public $ConnectionTimeout;

    /**
     * @var string
     */
    public $Database;

    /**
     * @var string
     */
    public $DataSource;

    /**
     * @var string
     */
    public $ServerVersion;

    /**
     * @var \System\Data\ConnectionState
     */
    public $State;

    /**
     * @var bool
     */
    public $CanCreateBatch;

    /**
     * @var \Pchp\Core\ClrEvent
     * Use: $hook = $this->StateChange->add(callable $callback);
     */
    public $StateChange;

    /**
     * @method \System\Data\Common\DbTransaction BeginTransaction(\System\Data\IsolationLevel $isolationLevel)
     * @method \System\Data\DataTable GetSchema(string $collectionName)
     * @method \System\Data\DataTable GetSchema(string $collectionName, array $restrictionValues)
     * @method \System\Threading\Tasks\Task OpenAsync(\System\Threading\CancellationToken $cancellationToken)
     */
    /**
     * @return \System\Data\Common\DbTransaction
     */
    public function BeginTransaction() {}

    /**
     * @return void
     */
    public function Close() {}

    /**
     * @return \System\Threading\Tasks\Task
     */
    public function CloseAsync() {}

    /**
     * @return \System\Threading\Tasks\ValueTask
     */
    public function DisposeAsync() {}

    /**
     * @param string $databaseName
     * @return void
     */
    public function ChangeDatabase($databaseName) {}

    /**
     * @param string $databaseName
     * @param \System\Threading\CancellationToken $cancellationToken
     * @return \System\Threading\Tasks\Task
     */
    public function ChangeDatabaseAsync($databaseName, $cancellationToken = null) {}

    /**
     * @return \System\Data\Common\DbBatch
     */
    public function CreateBatch() {}

    /**
     * @return \System\Data\Common\DbCommand
     */
    public function CreateCommand() {}

    /**
     * @param \System\Transactions\Transaction $transaction
     * @return void
     */
    public function EnlistTransaction($transaction) {}

    /**
     * @return \System\Data\DataTable
     */
    public function GetSchema() {}

    /**
     * @return void
     */
    public function Open() {}

    /**
     * @return \System\Threading\Tasks\Task
     */
    public function OpenAsync() {}

    /**
     * @return string
     */
    public function get_ConnectionString() {}

    /**
     * @param string $value
     * @return void
     */
    public function set_ConnectionString($value) {}

    /**
     * @return int
     */
    public function get_ConnectionTimeout() {}

    /**
     * @return string
     */
    public function get_Database() {}

    /**
     * @return \System\Data\ConnectionState
     */
    public function get_State() {}

}
