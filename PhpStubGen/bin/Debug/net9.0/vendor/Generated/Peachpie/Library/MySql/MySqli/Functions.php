<?php
declare(strict_types=1);

namespace Peachpie\Library\MySql\MySqli;

/**
 * Stub generated from .NET type Peachpie.Library.MySql.MySqli.Functions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * MySqli procedural style API.
 */
abstract class Functions
{
    /**
     * @method \Peachpie\Library\MySql\MySqli\mysqli mysqli_connect(\Pchp\Core\Context $ctx, string $host, string $username, string $passwd, string $dbname, int $port, string $socket, int $flags)
     */
    /**
     * Initializes MySQLi and returns a resource for use with mysqli_real_connect().
     * @return \Peachpie\Library\MySql\MySqli\mysqli
     */
    public static function mysqli_init() {}

    /**
     * Pings a server connection, or tries to reconnect if the connection has gone down.
     * @param \Peachpie\Library\MySql\MySqli\mysqli $link
     * @return bool
     */
    public static function mysqli_ping($link) {}

    /**
     * Closes a previously opened database connection.
     * @param \Peachpie\Library\MySql\MySqli\mysqli $link
     * @return bool
     */
    public static function mysqli_close($link) {}

    /**
     * Opens a connection to a mysql server
     * @param \Pchp\Core\Context $ctx
     * @param \Peachpie\Library\MySql\MySqli\mysqli $link
     * @param string $host
     * @param string $username
     * @param string $passwd
     * @param string $dbname
     * @param int $port
     * @param string $socket
     * @param int $flags
     * @return bool
     */
    public static function mysqli_real_connect($ctx, $link, $host = null, $username = null, $passwd = null, $dbname = null, $port = null, $socket = null, $flags = null) {}

    /**
     * Creates a connection resource using an existing  instance.
     * @param \Pchp\Core\Context $ctx
     * @param \System\Data\IDbConnection $dbconnection
     * @return \Peachpie\Library\MySql\MySqli\mysqli
     */
    public static function mysqli_connect($ctx, $dbconnection) {}

    /**
     * Escapes special characters in a string for use in an SQL statement, taking into account the current charset of the connection.
     * @param \Peachpie\Library\MySql\MySqli\mysqli $link
     * @param \Pchp\Core\PhpString $escapestr
     * @return \Pchp\Core\PhpString
     */
    public static function mysqli_escape_string($link, $escapestr) {}

    /**
     * Escapes special characters in a string for use in an SQL statement, taking into account the current charset of the connection.
     * @param \Peachpie\Library\MySql\MySqli\mysqli $link
     * @param \Pchp\Core\PhpString $escapestr
     * @return \Pchp\Core\PhpString
     */
    public static function mysqli_real_escape_string($link, $escapestr) {}

    /**
     * Gets the number of affected rows in a previous MySQL operation.
     * @param \Peachpie\Library\MySql\MySqli\mysqli $link
     * @return int
     */
    public static function mysqli_affected_rows($link) {}

    /**
     * Returns a string description of the last error.
     * @param \Peachpie\Library\MySql\MySqli\mysqli $link
     * @return string
     */
    public static function mysqli_error($link) {}

    /**
     * The connection error message. Otherwise null.
     * @param \Pchp\Core\Context $ctx
     * @param \Peachpie\Library\MySql\MySqli\mysqli $link
     * @return string
     */
    public static function mysqli_connect_error($ctx, $link = null) {}

    /**
     * Returns the error code from last connect call.
     * @param \Pchp\Core\Context $ctx
     * @param \Peachpie\Library\MySql\MySqli\mysqli $link
     * @return int
     */
    public static function mysqli_connect_errno($ctx, $link = null) {}

    /**
     * Returns the error code for the most recent function call.
     * @param \Peachpie\Library\MySql\MySqli\mysqli $link
     * @return int
     */
    public static function mysqli_errno($link) {}

    /**
     * Sets the default client character set.
     * @param \Peachpie\Library\MySql\MySqli\mysqli $link
     * @param string $charset
     * @return bool
     */
    public static function mysqli_set_charset($link, $charset) {}

    /**
     * Returns the version of the MySQL server.
     * @param \Peachpie\Library\MySql\MySqli\mysqli $link
     * @return string
     */
    public static function mysqli_get_server_info($link) {}

    /**
     * Returns a string representing the type of connection used.
     * @param \Peachpie\Library\MySql\MySqli\mysqli $link
     * @return string
     */
    public static function mysqli_get_host_info($link) {}

    /**
     * Returns the version of the MySQL server as an integer.
     * @param \Peachpie\Library\MySql\MySqli\mysqli $link
     * @return int
     */
    public static function mysqli_get_server_version($link) {}

    /**
     * Get MySQL client info.
     * @param \Peachpie\Library\MySql\MySqli\mysqli $link
     * @return string
     */
    public static function mysqli_get_client_info($link = null) {}

    /**
     * Returns the MySQL client version as an integer.
     * @param \Peachpie\Library\MySql\MySqli\mysqli $link
     * @return int
     */
    public static function mysqli_get_client_version($link = null) {}

    /**
     * Returns the default character set for the database connection.
     * @param \Peachpie\Library\MySql\MySqli\mysqli $link
     * @return string
     */
    public static function mysqli_client_encoding($link) {}

    /**
     * Returns the default character set for the database connection.
     * @param \Peachpie\Library\MySql\MySqli\mysqli $link
     * @return string
     */
    public static function mysqli_character_set_name($link) {}

    /**
     * Check if there are any more query results from a multi query.
     * @param \Peachpie\Library\MySql\MySqli\mysqli $link
     * @return bool
     */
    public static function mysqli_more_results($link) {}

    /**
     * Prepare next result from multi_query.
     * @param \Peachpie\Library\MySql\MySqli\mysqli $link
     * @return bool
     */
    public static function mysqli_next_result($link) {}

    /**
     * Returns the thread ID for the current connection.
     * @param \Peachpie\Library\MySql\MySqli\mysqli $link
     * @return int
     */
    public static function mysqli_thread_id($link) {}

    /**
     * Selects the default database for database queries.
     * @param \Peachpie\Library\MySql\MySqli\mysqli $link
     * @param string $dbname
     * @return bool
     */
    public static function mysqli_select_db($link, $dbname) {}

    /**
     * Performs a query on the database.
     * @param \Peachpie\Library\MySql\MySqli\mysqli $link
     * @param \Pchp\Core\PhpString $query
     * @param int $resultmode
     * @return \Pchp\Core\PhpValue
     */
    public static function mysqli_query($link, $query, $resultmode = null) {}

    /**
     * Returns the number of columns for the most recent query on the connection.
     * @param \Peachpie\Library\MySql\MySqli\mysqli $link
     * @return int
     */
    public static function mysqli_field_count($link) {}

    /**
     * Returns the auto generated id used in the latest query.
     * @param \Peachpie\Library\MySql\MySqli\mysqli $link
     * @return int
     */
    public static function mysqli_insert_id($link) {}

    /**
     * Used to set extra connect options and affect behavior for a connection.
     * @param \Peachpie\Library\MySql\MySqli\mysqli $link
     * @param int $option
     * @param \Pchp\Core\PhpValue $value
     * @return bool
     */
    public static function mysqli_options($link, $option, $value) {}

    /**
     * Used for establishing secure connections using SSL
     * @param \Peachpie\Library\MySql\MySqli\mysqli $link
     * @param string $key
     * @param string $cert
     * @param string $ca
     * @param string $capath
     * @param string $cipher
     * @return bool Always true.
     */
    public static function mysqli_ssl_set($link, $key = null, $cert = null, $ca = null, $capath = null, $cipher = null) {}

    /**
     * Prepare an SQL statement for execution.
     * @param \Peachpie\Library\MySql\MySqli\mysqli $link
     * @param string $query
     * @return \Peachpie\Library\MySql\MySqli\mysqli_stmt
     */
    public static function mysqli_prepare($link, $query = null) {}

    /**
     * Prepare an SQL statement for execution.
     * @param \Peachpie\Library\MySql\MySqli\mysqli_stmt $stmt
     * @param string $query
     * @return bool
     */
    public static function mysqli_stmt_prepare($stmt, $query) {}

    /**
     * Binds variables to a prepared statement as parameters.
     * @param \Peachpie\Library\MySql\MySqli\mysqli_stmt $stmt
     * @param string $types
     * @param array $variables
     * @return bool
     */
    public static function mysqli_stmt_bind_param($stmt, $types, $variables) {}

    /**
     * Send data in blocks.
     * @param \Peachpie\Library\MySql\MySqli\mysqli_stmt $stmt
     * @param int $param_nr
     * @param \Pchp\Core\PhpString $data
     * @return bool
     */
    public static function mysqli_stmt_send_long_data($stmt, $param_nr, $data) {}

    /**
     * Executes a prepared Query. Alias for .
     * @param \Peachpie\Library\MySql\MySqli\mysqli_stmt $stmt
     * @return bool
     */
    public static function mysqli_execute($stmt) {}

    /**
     * Executes a prepared Query.
     * @param \Peachpie\Library\MySql\MySqli\mysqli_stmt $stmt
     * @return bool
     */
    public static function mysqli_stmt_execute($stmt) {}

    /**
     * Initializes a statement and returns an object for use with mysqli_stmt_prepare.
     * @param \Peachpie\Library\MySql\MySqli\mysqli $link
     * @return \Peachpie\Library\MySql\MySqli\mysqli_stmt
     */
    public static function mysqli_stmt_init($link) {}

    /**
     * Closes a prepared statement.
     * @param \Peachpie\Library\MySql\MySqli\mysqli_stmt $stmt
     * @return bool
     */
    public static function mysqli_stmt_close($stmt) {}

    /**
     * Get the ID generated from the previous INSERT operation.
     * @param \Peachpie\Library\MySql\MySqli\mysqli_stmt $stmt
     * @return int
     */
    public static function mysqli_stmt_insert_id($stmt) {}

    /**
     * Returns the total number of rows changed, deleted, or inserted by the last executed statement .
     * @param \Peachpie\Library\MySql\MySqli\mysqli_stmt $stmt
     * @return int
     */
    public static function mysqli_stmt_affected_rows($stmt) {}

    /**
     * Seeks to an arbitrary row in statement result set.
     * @param \Peachpie\Library\MySql\MySqli\mysqli_stmt $stmt
     * @param int $offset
     * @return void
     */
    public static function mysqli_stmt_data_seek($stmt, $offset) {}

    /**
     * Gets a result set from a prepared statement.
     * @param \Peachpie\Library\MySql\MySqli\mysqli_stmt $stmt
     * @return \Peachpie\Library\MySql\MySqli\mysqli_result
     */
    public static function mysqli_stmt_get_result($stmt) {}

    /**
     * Fetch a result row as an associative array.
     * @param \Peachpie\Library\MySql\MySqli\mysqli_result $result A result set identifier.
     * @return \Pchp\Core\PhpArray Returns an associative array of strings representing the fetched row in the result set, where each key in the array represents the name of one of the result set's columns or NULL if there are no more rows in resultset.  If two or more columns of the result have the same field names, the last column will take precedence. To access the other column(s) of the same name, you either need to access the result with numeric indices by using mysqli_fetch_row() or add alias names.
     */
    public static function mysqli_fetch_assoc($result) {}

    /**
     * Fetch a result row as an associative, a numeric array, or both.
     * @param \Peachpie\Library\MySql\MySqli\mysqli_result $result
     * @param int $resulttype
     * @return \Pchp\Core\PhpArray
     */
    public static function mysqli_fetch_array($result, $resulttype = null) {}

    /**
     * Get a result row as an enumerated array.
     * @param \Peachpie\Library\MySql\MySqli\mysqli_result $result
     * @return \Pchp\Core\PhpArray
     */
    public static function mysqli_fetch_row($result) {}

    /**
     * Returns the current row of a result set as an object.
     * @param \Peachpie\Library\MySql\MySqli\mysqli_result $result
     * @param string $class_name
     * @param \Pchp\Core\PhpArray $class_params
     * @return \System\Object
     */
    public static function mysqli_fetch_object($result, $class_name = null, $class_params = null) {}

    /**
     * Fetches single scalar value from the result set.
     * @param \Peachpie\Library\MySql\MySqli\mysqli_result $result
     * @param int $column
     * @return \Pchp\Core\PhpValue
     */
    public static function mysqli_fetch_column($result, $column = null) {}

    /**
     * Returns an array of objects representing the fields in a result set.
     * @param \Peachpie\Library\MySql\MySqli\mysqli_result $result
     * @return \Pchp\Core\PhpArray
     */
    public static function mysqli_fetch_fields($result) {}

    /**
     * Returns the next field in the result set.
     * @param \Peachpie\Library\MySql\MySqli\mysqli_result $result
     * @return \stdClass
     */
    public static function mysqli_fetch_field($result) {}

    /**
     * Fetch meta-data for a single field.
     * @param \Peachpie\Library\MySql\MySqli\mysqli_result $result
     * @param int $fieldnr
     * @return \stdClass
     */
    public static function mysqli_fetch_field_direct($result, $fieldnr) {}

    /**
     * Get the number of fields in a result.
     * @param \Peachpie\Library\MySql\MySqli\mysqli_result $result
     * @return int
     */
    public static function mysqli_num_fields($result) {}

    /**
     * Get current field offset of a result pointer..
     * @param \Peachpie\Library\MySql\MySqli\mysqli_result $result
     * @return int
     */
    public static function mysqli_field_tell($result) {}

    /**
     * Gets the number of rows in a result.
     * @param \Peachpie\Library\MySql\MySqli\mysqli_result $result
     * @return int
     */
    public static function mysqli_num_rows($result) {}

    /**
     * Adjusts the result pointer to an arbitrary row in the result.
     * @param \Peachpie\Library\MySql\MySqli\mysqli_result $result
     * @param int $offset
     * @return bool
     */
    public static function mysqli_data_seek($result, $offset) {}

    /**
     * Returns the current row of a result set as an object.
     * @param \Peachpie\Library\MySql\MySqli\mysqli_result $result
     * @param int $fieldnr
     * @return bool
     */
    public static function mysqli_field_seek($result, $fieldnr) {}

    /**
     * Frees the memory associated with a result. Alias to
     * @param \Peachpie\Library\MySql\MySqli\mysqli_result $result
     * @return void
     */
    public static function mysqli_free_result($result) {}

    /**
     * Returns whether thread safety is given or not.
     * @return bool
     */
    public static function mysqli_thread_safe() {}

    /**
     * Sets mysqli error reporting mode.
     * @param \Pchp\Core\Context $ctx
     * @param \Peachpie\Library\MySql\MySqli\ReportMode $flags
     * @return bool
     */
    public static function mysqli_report($ctx, $flags) {}

}
