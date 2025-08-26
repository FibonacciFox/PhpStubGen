<?php
declare(strict_types=1);

namespace System\Data\SqlClient;

/**
 * Stub generated from .NET type System.Data.SqlClient.SqlConnection
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a connection to a SQL Server database. This class cannot be inherited.
 */
class SqlConnection extends \System\Data\Common\DbConnection implements \System\ICloneable
{
    /**
     * @var string
     * Gets or sets the access token for the connection.
     */
    public $AccessToken;

    /**
     * @var \System\Guid
     * The connection ID of the most recent connection attempt, regardless of whether the attempt succeeded or failed.
     */
    public $ClientConnectionId;

    /**
     * @var string
     * Gets or sets the string used to open a SQL Server database.
     */
    public $ConnectionString;

    /**
     * @var int
     * Gets the time to wait while trying to establish a connection before terminating the attempt and generating an error.
     */
    public $ConnectionTimeout;

    /**
     * @var \System\Data\SqlClient\SqlCredential
     * Gets or sets the  object for this connection.
     */
    public $Credential;

    /**
     * @var string
     * Gets the name of the current database or the database to be used after a connection is opened.
     */
    public $Database;

    /**
     * @var string
     * Gets the name of the instance of SQL Server to which to connect.
     */
    public $DataSource;

    /**
     * @var bool
     * Gets or sets the  property.
     */
    public $FireInfoMessageEventOnUserErrors;

    /**
     * @var int
     * Gets the size (in bytes) of network packets used to communicate with an instance of SQL Server.
     */
    public $PacketSize;

    /**
     * @var string
     * Gets a string that contains the version of the instance of SQL Server to which the client is connected.
     */
    public $ServerVersion;

    /**
     * @var \System\Data\ConnectionState
     * Indicates the state of the  during the most recent network operation performed on the connection.
     */
    public $State;

    /**
     * @var bool
     * When set to , enables statistics gathering for the current connection.
     */
    public $StatisticsEnabled;

    /**
     * @var string
     * Gets a string that identifies the database client.
     */
    public $WorkstationId;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when SQL Server returns a warning or informational message.
     * Use: $hook = $this->InfoMessage->add(callable $callback);
     */
    public $InfoMessage;

    /**
     * @method \System\Data\SqlClient\SqlTransaction BeginTransaction(\System\Data\IsolationLevel $iso)
     * @method \System\Data\SqlClient\SqlTransaction BeginTransaction(\System\Data\IsolationLevel $iso, string $transactionName)
     * @method \System\Data\SqlClient\SqlTransaction BeginTransaction(string $transactionName)
     * @method void ChangePassword(string $connectionString, \System\Data\SqlClient\SqlCredential $credential, \System\Security\SecureString $newPassword)
     * @method \System\Data\DataTable GetSchema(string $collectionName)
     * @method \System\Data\DataTable GetSchema(string $collectionName, array $restrictionValues)
     */
    /**
     * Starts a database transaction.
     * @return \System\Data\SqlClient\SqlTransaction An object representing the new transaction.
     */
    public function BeginTransaction() {}

    /**
     * Changes the current database for an open .
     * @param string $database The name of the database to use instead of the current database.
     * @return void
     */
    public function ChangeDatabase($database) {}

    /**
     * Changes the SQL Server password for the user indicated in the connection string to the supplied new password.
     * @param string $connectionString The connection string that contains enough information to connect to the server that you want. The connection string must contain the user ID and the current password.
     * @param string $newPassword The new password to set. This password must comply with any password security policy set on the server, including minimum length, requirements for specific characters, and so on.
     * @return void
     */
    public static function ChangePassword($connectionString, $newPassword) {}

    /**
     * Empties the connection pool.
     * @return void
     */
    public static function ClearAllPools() {}

    /**
     * Empties the connection pool associated with the specified connection.
     * @param \System\Data\SqlClient\SqlConnection $connection The  to be cleared from the pool.
     * @return void
     */
    public static function ClearPool($connection) {}

    /**
     * Closes the connection to the database. This is the preferred method of closing any open connection.
     * @return void
     */
    public function Close() {}

    /**
     * Creates and returns a  object associated with the .
     * @return \System\Data\SqlClient\SqlCommand A  object.
     */
    public function CreateCommand() {}

    /**
     * Returns schema information for the data source of this . For more information about scheme, see SQL Server Schema Collections.
     * @return \System\Data\DataTable A  that contains schema information.
     */
    public function GetSchema() {}

    /**
     * Opens a database connection with the property settings specified by the .
     * @return void
     */
    public function Open() {}

    /**
     * An asynchronous version of , which opens a database connection with the property settings specified by the . The cancellation token can be used to request that the operation be abandoned before the connection timeout elapses.  Exceptions will be propagated via the returned Task. If the connection timeout time elapses without successfully connecting, the returned Task will be marked as faulted with an Exception. The implementation returns a Task without blocking the calling thread for both pooled and non-pooled connections.
     * @param \System\Threading\CancellationToken $cancellationToken The cancellation instruction.
     * @return \System\Threading\Tasks\Task A task representing the asynchronous operation.
     */
    public function OpenAsync($cancellationToken) {}

    /**
     * If statistics gathering is enabled, all values are reset to zero.
     * @return void
     */
    public function ResetStatistics() {}

    /**
     * Returns a name value pair collection of statistics at the point in time the method is called.
     * @return \System\Collections\IDictionary Returns a reference of type  of  items.
     */
    public function RetrieveStatistics() {}

    /**
     * @return \System\Object
     */
    public function Clone() {}

}
