<?php
declare(strict_types=1);

namespace Peachpie\Library\PDO;

/**
 * Stub generated from .NET type Peachpie.Library.PDO.PDOStatement
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * PDOStatement class
 */
class PDOStatement implements \Traversable
{
    /**
     * @var string
     * Used query string.
     */
    public $queryString;

    /**
     * Binds a value to a parameter.
     * @param \Pchp\Core\IntStringKey $parameter Parameter identifier. For a prepared statement using named placeholders, this will be a parameter name of the form :name. For a prepared statement using question mark placeholders, this will be the 1-indexed position of the parameter.
     * @param \Pchp\Core\PhpValue $value The value to bind to the parameter.
     * @param \Peachpie\Library\PDO\PDO\PARAM $data_type Explicit data type for the parameter using the PDO::PARAM_* constants.
     * @return bool Returns TRUE on success or FALSE on failure
     */
    public function bindValue($parameter, $value, $data_type = null) {}

    /**
     * Closes the cursor, enabling the statement to be executed again.
     * @return bool Returns TRUE on success or FALSE on failure
     */
    public function closeCursor() {}

    /**
     * Returns the number of columns in the result set
     * @return int Returns the number of columns in the result set represented by the  object, even if the result set is empty. If there is no result set,  returns 0.
     */
    public function columnCount() {}

    /**
     * Dump an SQL prepared command.
     * @return void
     */
    public function debugDumpParams() {}

    /**
     * Fetch the SQLSTATE associated with the last operation on the statement handle
     * @return string Identical to PDO::errorCode(), except that PDOStatement::errorCode() only retrieves error codes for operations performed with PDOStatement objects
     */
    public function errorCode() {}

    /**
     * Fetch extended error information associated with the last operation on the statement handle.
     * @return \Pchp\Core\PhpArray PDOStatement::errorInfo() returns an array of error information about the last operation performed by this statement handle.
     */
    public function errorInfo() {}

    /**
     * Executes a prepared statement
     * @param \Pchp\Core\PhpArray $input_parameters An array of values with as many elements as there are bound parameters in the SQL statement being executed. All values are treated as PDO::PARAM_STR.
     * @return bool Returns TRUE on success or FALSE on failure
     */
    public function execute($input_parameters = null) {}

    /**
     * Fetches the specified fetch style.
     * @param \Peachpie\Library\PDO\PDO\PDO_FETCH $fetch_style Controls how the next row will be returned to the caller. This value must be one of the PDO::FETCH_* constants.
     * @param \Peachpie\Library\PDO\PDO\PDO_FETCH_ORI $cursor_orientation This value determines which row will be returned to the caller.
     * @param int $cursor_offet Relative or absolute position move for the cursor.
     * @return \Pchp\Core\PhpValue The return value of this function on success depends on the fetch type. In all cases, FALSE is returned on failure.
     */
    public function fetch($fetch_style = null, $cursor_orientation = null, $cursor_offet = null) {}

    /**
     * Controls the contents of the returned array as documented in PDOStatement::fetch()
     * @param \Peachpie\Library\PDO\PDO\PDO_FETCH $fetch_style The fetch style.
     * @param \Pchp\Core\PhpValue $fetch_argument This argument has a different meaning depending on the value of the fetch_style parameter.
     * @param \Pchp\Core\PhpArray $ctor_args Arguments of custom class constructor when the fetch_style parameter is PDO::FETCH_CLASS.
     * @return \Pchp\Core\PhpArray An array containing all of the remaining rows in the result set. FALSE on failure.
     */
    public function fetchAll($fetch_style = null, $fetch_argument = null, $ctor_args = null) {}

    /**
     * Returns a single column from the next row of a result set.
     * @param int $column_number 0-indexed number of the column you wish to retrieve from the row. If no value is supplied, PDOStatement::fetchColumn() fetches the first column
     * @return \Pchp\Core\PhpValue Single column from the next row of a result set or FALSE if there are no more rows
     */
    public function fetchColumn($column_number = null) {}

    /**
     * Fetches the next row and returns it as an object.
     * @param string $class_name Name of the created class.
     * @param \Pchp\Core\PhpArray $ctor_args Elements of this array are passed to the constructor.
     * @return \System\Object Returns an instance of the required class with property names that correspond to the column names or FALSE on failure
     */
    public function fetchObject($class_name = null, $ctor_args = null) {}

    /**
     * Retrieve a statement attribute.
     * @param int $attribute
     * @return \Pchp\Core\PhpValue Returns the attribute value
     */
    public function getAttribute($attribute) {}

    /**
     * Set a statement attribute.
     * @param int $attribute The attribute.
     * @param \Pchp\Core\PhpValue $value The value.
     * @return bool Returns TRUE on success or FALSE on failure
     */
    public function setAttribute($attribute, $value) {}

    /**
     * Returns metadata for a column in a result set.
     * @param int $column The 0-indexed column in the result set.
     * @return \Pchp\Core\PhpArray Returns an associative array containing the values representing the metadata for a single column
     */
    public function getColumnMeta($column) {}

    /**
     * Advances to the next rowset in a multi-rowset statement handle.
     * @return bool Returns TRUE on success or FALSE on failure
     */
    public function nextRowset() {}

    /**
     * Returns the number of rows affected by the last SQL statement
     * @return int
     */
    public function rowCount() {}

    /**
     * Set the default fetch mode for this statement
     * @param \Peachpie\Library\PDO\PDO\PDO_FETCH $mode The fetch mode.
     * @param array $args args[0] For FETCH_COLUMN : column number. For FETCH_CLASS : the class name. For FETCH_INTO, the object. args[1] For FETCH_CLASS : the constructor arguments.
     * @return bool Returns TRUE on success or FALSE on failure
     */
    public function setFetchMode($mode, $args) {}

}
