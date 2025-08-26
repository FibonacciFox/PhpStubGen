<?php
declare(strict_types=1);

namespace MySqlConnector;

/**
 * Stub generated from .NET type MySqlConnector.MySqlConnection
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * represents a connection to a MySQL database.
 */
class MySqlConnection extends \System\Data\Common\DbConnection implements \System\ICloneable
{
    /**
     * @var string
     */
    public $ConnectionString;

    /**
     * @var string
     */
    public $Database;

    /**
     * @var \System\Data\ConnectionState
     */
    public $State;

    /**
     * @var string
     */
    public $DataSource;

    /**
     * @var string
     */
    public $ServerVersion;

    /**
     * @var int
     * The connection ID from MySQL Server.
     */
    public $ServerThread;

    /**
     * @var \System\Net\Security\RemoteCertificateValidationCallback
     * Gets or sets the delegate used to verify that the server's certificate is valid.
     */
    public $RemoteCertificateValidationCallback;

    /**
     * @var int
     * Gets the time (in seconds) to wait while trying to establish a connection before terminating the attempt and generating an error. This value is controlled by , which defaults to 15 seconds.
     */
    public $ConnectionTimeout;

    /**
     * @var bool
     */
    public $CanCreateBatch;

    /**
     * @var \Pchp\Core\ClrEvent
     * Use: $hook = $this->InfoMessage->add(callable $callback);
     */
    public $InfoMessage;

    /**
     * @method \MySqlConnector\MySqlTransaction BeginTransaction(\System\Data\IsolationLevel $isolationLevel)
     * @method \MySqlConnector\MySqlTransaction BeginTransaction(\System\Data\IsolationLevel $isolationLevel, bool $isReadOnly)
     * @method \System\Data\DataTable GetSchema(string $collectionName)
     * @method \System\Data\DataTable GetSchema(string $collectionName, array $restrictionValues)
     */
    /**
     * Begins a database transaction.
     * @return \MySqlConnector\MySqlTransaction A  representing the new database transaction.
     */
    public function BeginTransaction() {}

    /**
     * @param \System\Transactions\Transaction $transaction
     * @return void
     */
    public function EnlistTransaction($transaction) {}

    /**
     * @return void
     */
    public function Close() {}

    /**
     * @return \System\Threading\Tasks\Task
     */
    public function CloseAsync() {}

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
     * @return \MySqlConnector\MySqlCommand
     */
    public function CreateCommand() {}

    /**
     * @return bool
     */
    public function Ping() {}

    /**
     * @return void
     */
    public function Open() {}

    /**
     * @param \System\Threading\CancellationToken $cancellationToken
     * @return \System\Threading\Tasks\Task
     */
    public function OpenAsync($cancellationToken) {}

    /**
     * Resets the session state of the current open connection; this clears temporary tables and user-defined variables.
     * @param \System\Threading\CancellationToken $cancellationToken A token to cancel the asynchronous operation.
     * @return \System\Threading\Tasks\ValueTask A ValueTask representing the asynchronous operation.
     */
    public function ResetConnectionAsync($cancellationToken = null) {}

    /**
     * Clears the connection pool that  belongs to.
     * @param \MySqlConnector\MySqlConnection $connection The  whose connection pool will be cleared.
     * @return void
     */
    public static function ClearPool($connection) {}

    /**
     * Asynchronously clears the connection pool that  belongs to.
     * @param \MySqlConnector\MySqlConnection $connection The  whose connection pool will be cleared.
     * @param \System\Threading\CancellationToken $cancellationToken A token to cancel the asynchronous operation.
     * @return \System\Threading\Tasks\Task A  representing the asynchronous operation.
     */
    public static function ClearPoolAsync($connection, $cancellationToken = null) {}

    /**
     * Clears all connection pools.
     * @return void
     */
    public static function ClearAllPools() {}

    /**
     * Asynchronously clears all connection pools.
     * @param \System\Threading\CancellationToken $cancellationToken A token to cancel the asynchronous operation.
     * @return \System\Threading\Tasks\Task A  representing the asynchronous operation.
     */
    public static function ClearAllPoolsAsync($cancellationToken = null) {}

    /**
     * Returns schema information for the data source of this .
     * @return \System\Data\DataTable A  containing schema information.
     */
    public function GetSchema() {}

    /**
     * Creates a  object for executing batched commands.
     * @return \MySqlConnector\MySqlBatch
     */
    public function CreateBatch() {}

    /**
     * @return \System\Threading\Tasks\ValueTask
     */
    public function DisposeAsync() {}

    /**
     * @return \MySqlConnector\MySqlConnection
     */
    public function Clone() {}

    /**
     * Returns an unopened copy of this connection with a new connection string. If the Password in  is not set, the password from this connection will be used. This allows creating a new connection with the same security information while changing other options, such as database or pooling.
     * @param string $connectionString The new connection string to be used.
     * @return \MySqlConnector\MySqlConnection A new  with different connection string options but the same password as this connection (unless overridden by ).
     */
    public function CloneWith($connectionString) {}

}
