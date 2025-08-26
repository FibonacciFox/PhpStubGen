<?php
declare(strict_types=1);

namespace Peachpie\Library\PDO;

/**
 * Stub generated from .NET type Peachpie.Library.PDO.PDO
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a connection between PHP and a database server
 */
class PDO implements \System\IDisposable
{
    /**
     * @var bool
     * ATTR_STRINGIFY_FETCHES option. Instructs the ResultResource to convert values to strings.
     */
    public $Stringify;

    /**
     * Retrieve a database connection attribute
     * @param \Peachpie\Library\PDO\PDO\PDO_ATTR $attribute The attribute.
     * @return \Pchp\Core\PhpValue A successful call returns the value of the requested PDO attribute. An unsuccessful call returns null.
     */
    public function getAttribute($attribute) {}

    /**
     * Set an attribute.
     * @param \Peachpie\Library\PDO\PDO\PDO_ATTR $attribute The attribute.
     * @param \Pchp\Core\PhpValue $value The value.
     * @return bool
     */
    public function setAttribute($attribute, $value) {}

    /**
     * Creates a PDO instance representing a connection to a database
     * @param string $dsn The DSN.
     * @param string $username The username.
     * @param string $password The password.
     * @param \Pchp\Core\PhpArray $options The options.
     * @return void
     */
    public function __construct($dsn, $username = null, $password = null, $options = null) {}

    /**
     * Checks if inside a transaction
     * @return bool
     */
    public function inTransaction() {}

    /**
     * @param \Pchp\Core\Context $ctx
     * @param string $name
     * @param \Pchp\Core\PhpArray $arguments
     * @return \Pchp\Core\PhpValue
     */
    public function __call($ctx, $name, $arguments) {}

    /**
     * This function returns all currently available PDO drivers which can be used in DSN parameter of  constructor.
     * @return \Pchp\Core\PhpArray
     */
    public static function getAvailableDrivers() {}

    /**
     * Execute an SQL statement and return the number of affected rows.
     * @param string $statement The statement.
     * @return int
     */
    public function exec($statement) {}

    /**
     * Initiates a transaction
     * @return bool True if transaction started successfully, or false
     */
    public function beginTransaction() {}

    /**
     * Commits a transaction
     * @return bool
     */
    public function commit() {}

    /**
     * Rolls back a transaction.
     * @return bool
     */
    public function rollBack() {}

    /**
     * Returns the ID of the last inserted row or sequence value.
     * @param string $name The name.
     * @return string
     */
    public function lastInsertId($name = null) {}

    /**
     * Prepares a statement for execution and returns a statement object.
     * @param string $statement The statement.
     * @param \Pchp\Core\PhpArray $driver_options The driver options.
     * @return \Peachpie\Library\PDO\PDOStatement
     */
    public function prepare($statement, $driver_options = null) {}

    /**
     * Executes an SQL statement, returning a result set as a PDOStatement object.
     * @param string $statement The statement.
     * @param array $args The arguments.
     * @return \Peachpie\Library\PDO\PDOStatement
     */
    public function query($statement, $args) {}

    /**
     * Quotes a string for use in a query.
     * @param string $str The string.
     * @param \Peachpie\Library\PDO\PDO\PARAM $parameter_type Type of the parameter.
     * @return string
     */
    public function quote($str, $parameter_type = null) {}

    /**
     * Fetch the SQLSTATE associated with the last operation on the database handle
     * @return string
     */
    public function errorCode() {}

    /**
     * Fetch extended error information associated with the last operation on the database handle
     * @return \Pchp\Core\PhpArray
     */
    public function errorInfo() {}

    /**
     * @return void
     */
    public function Dispose() {}

}
