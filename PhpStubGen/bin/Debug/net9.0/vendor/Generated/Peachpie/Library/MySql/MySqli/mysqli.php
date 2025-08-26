<?php
declare(strict_types=1);

namespace Peachpie\Library\MySql\MySqli;

/**
 * Stub generated from .NET type Peachpie.Library.MySql.MySqli.mysqli
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a connection between PHP and a MySQL database.
 */
class mysqli
{
    /**
     * @var int
     * Gets the number of affected rows in a previous MySQL operation.
     */
    public $affected_rows;

    /**
     * @var int
     * The connection error number or 0.
     */
    public $connect_errno;

    /**
     * @var string
     * The connection error message. Otherwise null.
     */
    public $connect_error;

    /**
     * @var int
     * Returns the error code for the most recent function call.
     */
    public $errno;

    /**
     * @var string
     * Returns a string description of the last error.
     */
    public $error;

    /**
     * @var int
     * Returns the number of columns for the most recent query.
     */
    public $field_count;

    /**
     * @var string
     * Get MySQL client info.
     */
    public $client_info;

    /**
     * @var int
     * Returns the MySQL client version as an integer.
     */
    public $client_version;

    /**
     * @var string
     * Returns a string representing the type of connection used.
     */
    public $host_info;

    /**
     * @var string
     * Returns the version of the MySQL server.
     */
    public $server_info;

    /**
     * @var int
     * Returns the version of the MySQL server as an integer.
     */
    public $server_version;

    /**
     * @var int
     * Returns the auto generated id used in the latest query.
     */
    public $insert_id;

    /**
     * @var int
     * Returns the thread ID for the current connection.
     */
    public $thread_id;

    /**
     * Open a new connection to the MySQL server.
     * @param \Pchp\Core\Context $ctx
     * @param string $host
     * @param string $username
     * @param string $passwd
     * @param string $dbname
     * @param int $port
     * @param string $socket
     * @param int $flags
     * @return void
     */
    public function __construct($ctx, $host = null, $username = null, $passwd = null, $dbname = null, $port = null, $socket = null, $flags = null) {}

    /**
     * Returns the default character set for the database connection.
     * @return string
     */
    public function character_set_name() {}

    /**
     * Closes a previously opened database connection.
     * @return bool
     */
    public function close() {}

    /**
     * Initializes MySQLi and returns a resource for use with mysqli_real_connect()
     * @return \Peachpie\Library\MySql\MySqli\mysqli
     */
    public static function init() {}

    /**
     * Check if there are any more query results from a multi query.
     * @return bool
     */
    public function more_results() {}

    /**
     * Performs a query on the database.
     * @param \Pchp\Core\PhpString $query
     * @return bool
     */
    public function multi_query($query) {}

    /**
     * Prepare next result from multi_query
     * @return bool
     */
    public function next_result() {}

    /**
     * Set options.
     * @param int $option
     * @param \Pchp\Core\PhpValue $value
     * @return bool
     */
    public function options($option, $value) {}

    /**
     * Pings a server connection, or tries to reconnect if the connection has gone down.
     * @return bool
     */
    public function ping() {}

    /**
     * Prepare an SQL statement for execution.
     * @param string $query
     * @return \Peachpie\Library\MySql\MySqli\mysqli_stmt
     */
    public function prepare($query) {}

    /**
     * Performs a query on the database.
     * @param \Pchp\Core\PhpString $query
     * @param int $resultmode
     * @return \Pchp\Core\PhpValue Returns FALSE on failure. For successful SELECT, SHOW, DESCRIBE or EXPLAIN queries mysqli_query() will return a mysqli_result object. For other successful queries mysqli_query() will return TRUE
     */
    public function query($query, $resultmode = null) {}

    /**
     * Opens a connection to a mysql server.
     * @param \Pchp\Core\Context $ctx
     * @param string $host
     * @param string $username
     * @param string $passwd
     * @param string $dbname
     * @param int $port
     * @param string $socket
     * @param int $flags
     * @return bool
     */
    public function real_connect($ctx, $host = null, $username = null, $passwd = null, $dbname = null, $port = null, $socket = null, $flags = null) {}

    /**
     * Escapes special characters in a string for use in an SQL statement, taking into account the current charset of the connection.
     * @param \Pchp\Core\PhpString $escapestr
     * @return \Pchp\Core\PhpString
     */
    public function escape_string($escapestr) {}

    /**
     * Escapes special characters in a string for use in an SQL statement, taking into account the current charset of the connection.
     * @param \Pchp\Core\PhpString $escapestr
     * @return \Pchp\Core\PhpString
     */
    public function real_escape_string($escapestr) {}

    /**
     * Selects the default database for database queries.
     * @param string $dbname
     * @return bool
     */
    public function select_db($dbname) {}

    /**
     * Sets the default client character set,
     * @param string $charset
     * @return bool
     */
    public function set_charset($charset) {}

    /**
     * Used for establishing secure connections using SSL
     * @param string $key The path name to the key file.
     * @param string $cert The path name to the certificate file.
     * @param string $ca The path name to the certificate authority file.
     * @param string $capath
     * @param string $cipher
     * @return bool Always true.
     */
    public function ssl_set($key = null, $cert = null, $ca = null, $capath = null, $cipher = null) {}

    /**
     * Initializes a statement and returns an object for use with mysqli_stmt_prepare.
     * @return \Peachpie\Library\MySql\MySqli\mysqli_stmt
     */
    public function stmt_init() {}

    /**
     * Returns whether thread safety is given or not.
     * @return bool
     */
    public function thread_safe() {}

}
