<?php
declare(strict_types=1);

namespace MySqlConnector;

/**
 * Stub generated from .NET type MySqlConnector.MySqlCommand
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * represents a SQL statement or stored procedure name to execute against a MySQL database.
 */
class MySqlCommand extends \System\Data\Common\DbCommand implements \MySqlConnector\Core\IMySqlCommand, \MySqlConnector\Core\ICancellableCommand, \System\ICloneable
{
    /**
     * @var \MySqlConnector\MySqlParameterCollection
     * The collection of  objects for this command.
     */
    public $Parameters;

    /**
     * @var string
     * Gets or sets the command text to execute.
     */
    public $CommandText;

    /**
     * @var bool
     */
    public $IsPrepared;

    /**
     * @var \MySqlConnector\MySqlTransaction
     */
    public $Transaction;

    /**
     * @var \MySqlConnector\MySqlConnection
     */
    public $Connection;

    /**
     * @var int
     */
    public $CommandTimeout;

    /**
     * @var \System\Data\CommandType
     */
    public $CommandType;

    /**
     * @var bool
     */
    public $DesignTimeVisible;

    /**
     * @var \System\Data\UpdateRowSource
     */
    public $UpdatedRowSource;

    /**
     * @var int
     * Holds the first automatically-generated ID for a value inserted in an AUTO_INCREMENT column in the last statement.
     */
    public $LastInsertedId;

    /**
     * @method \MySqlConnector\MySqlDataReader ExecuteReader(\System\Data\CommandBehavior $commandBehavior)
     */
    /**
     * @return \MySqlConnector\MySqlParameter
     */
    public function CreateParameter() {}

    /**
     * @return void
     */
    public function Cancel() {}

    /**
     * @return int
     */
    public function ExecuteNonQuery() {}

    /**
     * @return \System\Object
     */
    public function ExecuteScalar() {}

    /**
     * @return \MySqlConnector\MySqlDataReader
     */
    public function ExecuteReader() {}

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
     * @return \MySqlConnector\MySqlCommand
     */
    public function Clone() {}

    /**
     * @return \System\Threading\Tasks\ValueTask
     */
    public function DisposeAsync() {}

    /**
     * @return string
     */
    public function get_CommandText() {}

    /**
     * @return \System\Data\CommandType
     */
    public function get_CommandType() {}

    /**
     * @return bool
     */
    public function get_AllowUserVariables() {}

    /**
     * @return \System\Data\CommandBehavior
     */
    public function get_CommandBehavior() {}

    /**
     * @return \MySqlConnector\MySqlParameterCollection
     */
    public function get_RawParameters() {}

    /**
     * @return \MySqlConnector\Core\PreparedStatements
     */
    public function TryGetPreparedStatements() {}

    /**
     * @return \MySqlConnector\MySqlConnection
     */
    public function get_Connection() {}

    /**
     * @return int
     */
    public function get_LastInsertedId() {}

    /**
     * @param int $lastInsertedId
     * @return void
     */
    public function SetLastInsertedId($lastInsertedId) {}

    /**
     * @return \MySqlConnector\MySqlParameterCollection
     */
    public function get_OutParameters() {}

    /**
     * @param \MySqlConnector\MySqlParameterCollection $value
     * @return void
     */
    public function set_OutParameters($value) {}

    /**
     * @return \MySqlConnector\MySqlParameter
     */
    public function get_ReturnParameter() {}

    /**
     * @param \MySqlConnector\MySqlParameter $value
     * @return void
     */
    public function set_ReturnParameter($value) {}

    /**
     * @return \MySqlConnector\Core\ICancellableCommand
     */
    public function get_CancellableCommand() {}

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
