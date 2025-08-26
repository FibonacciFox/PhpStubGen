<?php
declare(strict_types=1);

namespace System\Data\Common;

/**
 * Stub generated from .NET type System.Data.Common.DbBatch
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class DbBatch implements \System\IDisposable, \System\IAsyncDisposable
{
    /**
     * @var \System\Data\Common\DbBatchCommandCollection
     */
    public $BatchCommands;

    /**
     * @var int
     */
    public $Timeout;

    /**
     * @var \System\Data\Common\DbConnection
     */
    public $Connection;

    /**
     * @var \System\Data\Common\DbTransaction
     */
    public $Transaction;

    /**
     * @param \System\Data\CommandBehavior $behavior
     * @return \System\Data\Common\DbDataReader
     */
    public function ExecuteReader($behavior = null) {}

    /**
     * @return int
     */
    public function ExecuteNonQuery() {}

    /**
     * @return \System\Object
     */
    public function ExecuteScalar() {}

    /**
     * @return void
     */
    public function Prepare() {}

    /**
     * @param \System\Threading\CancellationToken $cancellationToken
     * @return \System\Threading\Tasks\Task
     */
    public function PrepareAsync($cancellationToken = null) {}

    /**
     * @return void
     */
    public function Cancel() {}

    /**
     * @return \System\Data\Common\DbBatchCommand
     */
    public function CreateBatchCommand() {}

    /**
     * @return void
     */
    public function Dispose() {}

    /**
     * @return \System\Threading\Tasks\ValueTask
     */
    public function DisposeAsync() {}

}
