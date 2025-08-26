<?php
declare(strict_types=1);

namespace Peachpie\Library\MySql\MySqli;

/**
 * Stub generated from .NET type Peachpie.Library.MySql.MySqli.mysqli_stmt
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a prepared statement.
 */
class mysqli_stmt
{
    /**
     * @var int
     * Returns the total number of rows changed, deleted, or inserted by the last executed statement.
     */
    public $affected_rows;

    /**
     * @var int
     * Get the ID generated from the previous INSERT operation.
     */
    public $insert_id;

    /**
     * Constructs the object.
     * @param \Peachpie\Library\MySql\MySqli\mysqli $link
     * @param string $query
     * @return void
     */
    public function __construct($link, $query = null) {}

    /**
     * Binds variables to a prepared statement as parameters.
     * @param string $types
     * @param array $variables
     * @return bool
     */
    public function bind_param($types, $variables) {}

    /**
     * Send data in blocks.
     * @param int $param_nr
     * @param \Pchp\Core\PhpString $data
     * @return bool
     */
    public function send_long_data($param_nr, $data) {}

    /**
     * Closes a prepared statement.
     * @return bool
     */
    public function close() {}

    /**
     * Seeks to an arbitrary row in statement result set.
     * @param int $offset Must be between zero and the total number of rows minus one.
     * @return void
     */
    public function data_seek($offset) {}

    /**
     * Executes a prepared Query.
     * @return bool
     */
    public function execute() {}

    /**
     * Gets a result set from a prepared statement.
     * @return \Peachpie\Library\MySql\MySqli\mysqli_result
     */
    public function get_result() {}

    /**
     * Prepare an SQL statement for execution.
     * @param string $query
     * @return bool Returns TRUE on success or FALSE on failure.
     */
    public function prepare($query) {}

}
