<?php
declare(strict_types=1);

namespace Pchp\Library\Database;

/**
 * Stub generated from .NET type Pchp.Library.Database.ConnectionResource
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Abstract class implementing common functionality of PHP connection resources.
 */
abstract class ConnectionResource extends \Pchp\Core\PhpResource
{
    /**
     * @var string
     * Gets the connection string.
     */
    public $ConnectionString;

    /**
     * @var \Pchp\Library\Database\ResultResource
     * Last result resource.
     */
    public $LastResult;

    /**
     * @var \System\Exception
     * Gets an exception thrown by last performed operation or a null reference if that operation succeeded.
     */
    public $LastException;

    /**
     * @var int
     * Gets the number of rows affected by the last query executed on this connection.
     */
    public $LastAffectedRows;

    /**
     * Establishes the connection to the database. Gets false if connection can't be opened.
     * @return bool
     */
    public function Connect() {}

    /**
     * Builds a connection string in form of server=;user id=;password=.
     * @param string $server
     * @param string $user
     * @param string $password
     * @param string $additionalSettings
     * @return string
     */
    public static function BuildConnectionString($server, $user, $password, $additionalSettings) {}

    /**
     * Closes pending reader.
     * @return void
     */
    public function ClosePendingReader() {}

    /**
     * Executes a query on the connection.
     * @param string $query The query.
     * @param bool $convertTypes Whether to convert data types to PHP ones.
     * @return \Pchp\Library\Database\ResultResource PhpDbResult class representing the data read from database.
     */
    public function ExecuteQuery($query, $convertTypes) {}

    /**
     * Changes the active database on opened connection.
     * @param string $databaseName Database name.
     * @return bool True if the database was changed, otherwise false.
     */
    public function SelectDb($databaseName) {}

    /**
     * Gets a message from an exception raised by the connector. Removes the ending dot.
     * @param \System\Exception $e Exception.
     * @return string The message.
     */
    public function GetExceptionMessage($e) {}

    /**
     * Gets the last error message.
     * @return string The message or an empty string if no error occured.
     */
    public function GetLastErrorMessage() {}

    /**
     * Gets the last error number.
     * @return int -1 on error, zero otherwise.
     */
    public function GetLastErrorNumber() {}

}
