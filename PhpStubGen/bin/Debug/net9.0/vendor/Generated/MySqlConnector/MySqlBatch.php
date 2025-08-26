<?php
declare(strict_types=1);

namespace MySqlConnector;

/**
 * Stub generated from .NET type MySqlConnector.MySqlBatch
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * implements the new ADO.NET batching API. It is currently experimental and may change in the future.When using MariaDB (10.2 or later), the commands will be sent in a single batch, reducing network round-trip time. With other MySQL Servers, this may be no more efficient than executing the commands individually.Example usage: using var connection = new MySqlConnection("...connection string..."); await connection.OpenAsync();  using var batch = new MySqlBatch(connection) {  BatchCommands =  {  new MySqlBatchCommand("INSERT INTO departments(name) VALUES(@name);")  {  Parameters =  {  new MySqlParameter("@name", "Sales"),  },  },  new MySqlBatchCommand("SET @dept_id = last_insert_id()"),  new MySqlBatchCommand("INSERT INTO employees(name, department_id) VALUES(@name, @dept_id);")  {  Parameters =  {  new MySqlParameter("@name", "Jim Halpert"),  },  },   new MySqlBatchCommand("INSERT INTO employees(name, department_id) VALUES(@name, @dept_id);")  {  Parameters =  {  new MySqlParameter("@name", "Dwight Schrute"),  },  },  }, }; await batch.ExecuteNonQueryAsync();
 */
class MySqlBatch extends \System\Data\Common\DbBatch implements \MySqlConnector\Core\ICancellableCommand
{
    /**
     * @var \MySqlConnector\MySqlConnection
     */
    public $Connection;

    /**
     * @var \MySqlConnector\MySqlTransaction
     */
    public $Transaction;

    /**
     * @var \MySqlConnector\MySqlBatchCommandCollection
     * The collection of commands that will be executed in the batch.
     */
    public $BatchCommands;

    /**
     * @var int
     */
    public $Timeout;

    /**
     * Executes all the commands in the batch, returning a  that can iterate over the result sets. If multiple resultsets are returned, use to access them.
     * @param \System\Data\CommandBehavior $commandBehavior
     * @return \MySqlConnector\MySqlDataReader
     */
    public function ExecuteReader($commandBehavior = null) {}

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
     * @return void
     */
    public function Dispose() {}

    /**
     * @return int
     */
    public function get_CommandId() {}

    /**
     * @return int
     */
    public function get_CommandTimeout() {}

    /**
     * @return int
     */
    public function get_CancelAttemptCount() {}

    /**
     * @param int $value
     * @return void
     */
    public function set_CancelAttemptCount($value) {}

    /**
     * @return \MySqlConnector\MySqlConnection
     */
    public function get_Connection() {}

    /**
     * @param \System\Threading\CancellationToken $cancellationToken
     * @return \System\IDisposable
     */
    public function RegisterCancel($cancellationToken) {}

    /**
     * @param int $milliseconds
     * @return void
     */
    public function SetTimeout($milliseconds) {}

    /**
     * @return bool
     */
    public function get_IsTimedOut() {}

}
