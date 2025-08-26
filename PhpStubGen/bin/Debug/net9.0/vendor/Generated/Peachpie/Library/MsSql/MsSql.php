<?php
declare(strict_types=1);

namespace Peachpie\Library\MsSql;

/**
 * Stub generated from .NET type Peachpie.Library.MsSql.MsSql
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Implements PHP functions provided by MSSQL extension.
 */
abstract class MsSql
{
    /**
     * @method string mssql_field_name(\Pchp\Core\PhpResource $resultHandle, int $fieldIndex)
     * @method string mssql_field_type(\Pchp\Core\PhpResource $resultHandle, int $fieldIndex)
     * @method int mssql_field_length(\Pchp\Core\PhpResource $resultHandle, int $fieldIndex)
     */
    /**
     * Closes a specified connection.
     * @param \Pchp\Core\Context $ctx PHP context.
     * @param \Pchp\Core\PhpResource $linkIdentifier The connection resource.
     * @return bool true on success, false on failure.
     */
    public static function mssql_close($ctx, $linkIdentifier = null) {}

    /**
     * Establishes a connection to SQL server using a specified server, user, and password and default flags.
     * @param \Pchp\Core\Context $ctx PHP context.
     * @param string $server Server (host). A null reference means the default value.
     * @param string $user User name. A null reference means the default value.
     * @param string $password Password. A null reference means the default value.
     * @param bool $newLink Whether to create a new link.
     * @return \Pchp\Core\PhpResource Resource representing the connection or a null reference (false in PHP) on failure.
     */
    public static function mssql_connect($ctx, $server = null, $user = null, $password = null, $newLink = null) {}

    /**
     * Establishes a connection to SQL server using a specified server, user, and password and default flags.
     * @param \Pchp\Core\Context $ctx PHP context.
     * @param string $server Server (host). A null reference means the default value.
     * @param string $user User name. A null reference means the default value.
     * @param string $password Password. A null reference means the default value.
     * @param bool $newLink Whether to create a new link.
     * @return \Pchp\Core\PhpResource Resource representing the connection or a null reference (false in PHP) on failure.
     */
    public static function mssql_pconnect($ctx, $server = null, $user = null, $password = null, $newLink = null) {}

    /**
     * Releases a resource representing a query result.
     * @param \Pchp\Core\PhpResource $resultHandle Query result resource.
     * @return bool true on success, false on failure (invalid resource).
     */
    public static function mssql_free_result($resultHandle) {}

    /**
     * Selects the current DB for a specified connection.
     * @param \Pchp\Core\Context $ctx PHP context.
     * @param string $databaseName Name of the database.
     * @param \Pchp\Core\PhpResource $linkIdentifier Connection resource.
     * @return bool true on success, false on failure.
     */
    public static function mssql_select_db($ctx, $databaseName, $linkIdentifier = null) {}

    /**
     * Sends a query to the current database associated with a specified connection.
     * @param \Pchp\Core\Context $ctx PHP context.
     * @param string $query Query.
     * @param \Pchp\Core\PhpResource $linkIdentifier Connection resource.
     * @param int $batchSize Connection resource.
     * @return \Pchp\Core\PhpResource Query resource or a null reference (null in PHP) on failure.
     */
    public static function mssql_query($ctx, $query, $linkIdentifier = null, $batchSize = null) {}

    /**
     * Get a result row as an integer indexed array.
     * @param \Pchp\Core\PhpResource $resultHandle Query result resource.
     * @return \Pchp\Core\PhpArray Array indexed by integers starting from 0 containing values of the current row.
     */
    public static function mssql_fetch_row($resultHandle) {}

    /**
     * Get a result row as an associative array.
     * @param \Pchp\Core\PhpResource $resultHandle Query result resource.
     * @return \Pchp\Core\PhpArray Array indexed by column names containing values of the current row.
     */
    public static function mssql_fetch_assoc($resultHandle) {}

    /**
     * Get a result row as an array with a specified key format.
     * @param \Pchp\Core\PhpResource $resultHandle Query result resource.
     * @param \Peachpie\Library\MsSql\MsSql\QueryResultKeys $resultType Type(s) of keys in the resulting array.
     * @return \Pchp\Core\PhpArray Array containing values of the rows indexed by column keys and/or column indices depending on value of .
     */
    public static function mssql_fetch_array($resultHandle, $resultType = null) {}

    /**
     * Get a result row as an object.
     * @param \Pchp\Core\PhpResource $resultHandle Query result resource.
     * @return \stdClass Object whose fields contain values from the current row. Field names corresponds to the column names.
     */
    public static function mssql_fetch_object($resultHandle) {}

    /**
     * Get a number of affected rows in the previous operation.
     * @param \Pchp\Core\Context $ctx PHP context.
     * @param \Pchp\Core\PhpResource $linkIdentifier Connection resource.
     * @return int The number of affected rows or -1 if the last operation failed or the connection is invalid.
     */
    public static function mssql_rows_affected($ctx, $linkIdentifier) {}

    /**
     * Get number of columns (fields) in a specified result.
     * @param \Pchp\Core\PhpResource $resultHandle Query result resource.
     * @return int Number of columns in the specified result or 0 if the result resource is invalid.
     */
    public static function mssql_num_fields($resultHandle) {}

    /**
     * Get number of rows in a specified result.
     * @param \Pchp\Core\PhpResource $resultHandle Query result resource.
     * @return int Number of rows in the specified result or 0 if the result resource is invalid.
     */
    public static function mssql_num_rows($resultHandle) {}

    /**
     * Gets last error message.
     * @param \Pchp\Core\Context $ctx
     * @return string The message sent by server.
     */
    public static function mssql_get_last_message($ctx) {}

    /**
     * Sets a threshold for displaying errors sent by server. Not supported.
     * @param int $severity Severity threshold.
     * @return void
     */
    public static function mssql_min_error_severity($severity) {}

    /**
     * Sets a threshold for displaying messages sent by server. Not supported.
     * @param int $severity Severity threshold.
     * @return void
     */
    public static function mssql_min_message_severity($severity) {}

    /**
     * Gets a contents of a specified cell from a specified query result resource.
     * @param \Pchp\Core\Context $ctx PHP context.
     * @param \Pchp\Core\PhpResource $resultHandle Query result resource.
     * @param int $rowIndex Row index.
     * @param \Pchp\Core\PhpValue $field Column (field) integer index or string name.
     * @return \Pchp\Core\PhpValue The value of the cell or false on failure (invalid resource or row index).
     */
    public static function mssql_result($ctx, $resultHandle, $rowIndex, $field) {}

    /**
     * Fetches the next result set if the query returned multiple result sets.
     * @param \Pchp\Core\PhpResource $resultHandle Query result resource.
     * @return bool Whether the next result set is available.
     */
    public static function mssql_next_result($resultHandle) {}

    /**
     * Gets a name of the current column (field) in a result.
     * @param \Pchp\Core\PhpResource $resultHandle Query result resource.
     * @return string Name of the column or a null reference on failure (invalid resource or column index).
     */
    public static function mssql_field_name($resultHandle) {}

    /**
     * Gets a type of the current column (field) in a result.
     * @param \Pchp\Core\PhpResource $resultHandle Query result resource.
     * @return string MSSQL type translated to PHP terminology.
     */
    public static function mssql_field_type($resultHandle) {}

    /**
     * Gets a length of the current column (field) in a result.
     * @param \Pchp\Core\PhpResource $resultHandle Query result resource.
     * @return int Length of the column or a -1 on failure (invalid resource or column index).
     */
    public static function mssql_field_length($resultHandle) {}

    /**
     * Sets the result resource's current column (field) offset.
     * @param \Pchp\Core\PhpResource $resultHandle Query result resource.
     * @param int $fieldOffset New column offset.
     * @return bool true on success, false on failure (invalid resource or column offset).
     */
    public static function mssql_field_seek($resultHandle, $fieldOffset) {}

    /**
     * Sets the result resource's current row index.
     * @param \Pchp\Core\PhpResource $resultHandle Query result resource.
     * @param int $rowIndex New row index.
     * @return bool true on success, false on failure (invalid resource or row index).
     */
    public static function mssql_data_seek($resultHandle, $rowIndex) {}

    /**
     * Gets a PHP object whose properties describes a specified field.
     * @param \Pchp\Core\PhpResource $resultHandle Query result resource.
     * @param int $fieldIndex Field index.
     * @return \stdClass The PHP object.
     */
    public static function mssql_fetch_field($resultHandle, $fieldIndex = null) {}

    /**
     * Not supported.
     * @param \Pchp\Core\PhpResource $resultHandle
     * @return \Pchp\Core\PhpArray
     */
    public static function mssql_fetch_batch($resultHandle) {}

    /**
     * Initializes a stored procedure of a given name.
     * @param \Pchp\Core\Context $ctx PHP context.
     * @param string $procedureName Name of the stored procedure.
     * @param \Pchp\Core\PhpResource $linkIdentifier Connection resource.
     * @return \Pchp\Core\PhpResource Statement resource representing the procedure.
     */
    public static function mssql_init($ctx, $procedureName, $linkIdentifier) {}

    /**
     * Releases a resource representing a statement.
     * @param \Pchp\Core\PhpResource $statement Statement resource.
     * @return bool true on success, false on failure (invalid resource).
     */
    public static function mssql_free_statement($statement) {}

    /**
     * Binds a PHP variable to an SQL parameter of a statement.
     * @param \Pchp\Core\PhpResource $statement Statement resource.
     * @param string $parameterName Parameter name starting with '@' character.
     * @param \Pchp\Core\PhpAlias $variable PHP variable to bind to the parameter.
     * @param \Peachpie\Library\MsSql\MsSql\VariableType $type SQL type of the parameter.
     * @param bool $isOutput Whether the parameter is an output parameter.
     * @param bool $isNullable Whether the parameter accepts null values.
     * @param int $maxLength Maximum size of input data.
     * @return bool Whether binding succeeded.
     */
    public static function mssql_bind($statement, $parameterName, $variable, $type, $isOutput = null, $isNullable = null, $maxLength = null) {}

    /**
     * Executes a specified stored procedure statement.
     * @param \Pchp\Core\PhpResource $statement Statement resource (stored procedure).
     * @param bool $skipResults Whether to retrieve and return procedure output.
     * @return \System\Object Result resource containing procedure output, true if the procedure succeeded yet doesn't return any value, or false on failure.
     */
    public static function mssql_execute($statement, $skipResults = null) {}

    /**
     * Converts 16 bytes to a string representation of a GUID.
     * @param array $binary Binary representation of a GUID.
     * @param bool $shortFormat Whether to return a short format.
     * @return string String representation of a GUID.
     */
    public static function mssql_guid_string($binary, $shortFormat = null) {}

}
