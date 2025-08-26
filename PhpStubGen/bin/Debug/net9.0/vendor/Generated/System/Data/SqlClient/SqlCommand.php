<?php
declare(strict_types=1);

namespace System\Data\SqlClient;

/**
 * Stub generated from .NET type System.Data.SqlClient.SqlCommand
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a Transact-SQL statement or stored procedure to execute against a SQL Server database. This class cannot be inherited.
 */
class SqlCommand extends \System\Data\Common\DbCommand implements \System\ICloneable
{
    /**
     * @var string
     * Gets or sets the Transact-SQL statement, table name or stored procedure to execute at the data source.
     */
    public $CommandText;

    /**
     * @var int
     * Gets or sets the wait time before terminating the attempt to execute a command and generating an error.
     */
    public $CommandTimeout;

    /**
     * @var \System\Data\CommandType
     * Gets or sets a value indicating how the  property is to be interpreted.
     */
    public $CommandType;

    /**
     * @var \System\Data\SqlClient\SqlConnection
     * Gets or sets the  used by this instance of the .
     */
    public $Connection;

    /**
     * @var bool
     * Gets or sets a value indicating whether the command object should be visible in a Windows Form Designer control.
     */
    public $DesignTimeVisible;

    /**
     * @var \System\Data\Sql\SqlNotificationRequest
     * Gets or sets a value that specifies the  object bound to this command.
     */
    public $Notification;

    /**
     * @var \System\Data\SqlClient\SqlParameterCollection
     * Gets the .
     */
    public $Parameters;

    /**
     * @var \System\Data\SqlClient\SqlTransaction
     * Gets or sets the  within which the  executes.
     */
    public $Transaction;

    /**
     * @var \System\Data\UpdateRowSource
     * Gets or sets how command results are applied to the  when used by the Update method of the .
     */
    public $UpdatedRowSource;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when the execution of a Transact-SQL statement completes.
     * Use: $hook = $this->StatementCompleted->add(callable $callback);
     */
    public $StatementCompleted;

    /**
     * @method \System\IAsyncResult BeginExecuteNonQuery(\System\AsyncCallback $callback, \System\Object $stateObject)
     * @method \System\IAsyncResult BeginExecuteReader(\System\AsyncCallback $callback, \System\Object $stateObject)
     * @method \System\IAsyncResult BeginExecuteReader(\System\AsyncCallback $callback, \System\Object $stateObject, \System\Data\CommandBehavior $behavior)
     * @method \System\IAsyncResult BeginExecuteReader(\System\Data\CommandBehavior $behavior)
     * @method \System\IAsyncResult BeginExecuteXmlReader(\System\AsyncCallback $callback, \System\Object $stateObject)
     * @method \System\Data\SqlClient\SqlDataReader ExecuteReader(\System\Data\CommandBehavior $behavior)
     */
    /**
     * Initiates the asynchronous execution of the Transact-SQL statement or stored procedure that is described by this .
     * @return \System\IAsyncResult An  that can be used to poll or wait for results, or both; this value is also needed when invoking , which returns the number of affected rows.
     */
    public function BeginExecuteNonQuery() {}

    /**
     * Initiates the asynchronous execution of the Transact-SQL statement or stored procedure that is described by this , and retrieves one or more result sets from the server.
     * @return \System\IAsyncResult An  that can be used to poll or wait for results, or both; this value is also needed when invoking , which returns a  instance that can be used to retrieve the returned rows.
     */
    public function BeginExecuteReader() {}

    /**
     * Initiates the asynchronous execution of the Transact-SQL statement or stored procedure that is described by this  and returns results as an  object.
     * @return \System\IAsyncResult An  that can be used to poll or wait for results, or both; this value is also needed when invoking , which returns a single XML value.
     */
    public function BeginExecuteXmlReader() {}

    /**
     * Tries to cancel the execution of a .
     * @return void
     */
    public function Cancel() {}

    /**
     * Creates a new  object that is a copy of the current instance.
     * @return \System\Data\SqlClient\SqlCommand A new  object that is a copy of this instance.
     */
    public function Clone() {}

    /**
     * Creates a new instance of a  object.
     * @return \System\Data\SqlClient\SqlParameter A  object.
     */
    public function CreateParameter() {}

    /**
     * Finishes asynchronous execution of a Transact-SQL statement.
     * @param \System\IAsyncResult $asyncResult The  returned by the call to .
     * @return int The number of rows affected (the same behavior as ).
     */
    public function EndExecuteNonQuery($asyncResult) {}

    /**
     * Finishes asynchronous execution of a Transact-SQL statement, returning the requested .
     * @param \System\IAsyncResult $asyncResult The  returned by the call to .
     * @return \System\Data\SqlClient\SqlDataReader A  object that can be used to retrieve the requested rows.
     */
    public function EndExecuteReader($asyncResult) {}

    /**
     * Finishes asynchronous execution of a Transact-SQL statement, returning the requested data as XML.
     * @param \System\IAsyncResult $asyncResult The  returned by the call to .
     * @return \System\Xml\XmlReader An  object that can be used to fetch the resulting XML data.
     */
    public function EndExecuteXmlReader($asyncResult) {}

    /**
     * Executes a Transact-SQL statement against the connection and returns the number of rows affected.
     * @return int The number of rows affected.
     */
    public function ExecuteNonQuery() {}

    /**
     * Sends the  to the  and builds a .
     * @return \System\Data\SqlClient\SqlDataReader A  object.
     */
    public function ExecuteReader() {}

    /**
     * Executes the query, and returns the first column of the first row in the result set returned by the query. Additional columns or rows are ignored.
     * @return \System\Object The first column of the first row in the result set, or a null reference ( in Visual Basic) if the result set is empty. Returns a maximum of 2033 characters.
     */
    public function ExecuteScalar() {}

    /**
     * Sends the  to the  and builds an  object.
     * @return \System\Xml\XmlReader An  object.
     */
    public function ExecuteXmlReader() {}

    /**
     * Creates a prepared version of the command on an instance of SQL Server.
     * @return void
     */
    public function Prepare() {}

    /**
     * Resets the  property to its default value.
     * @return void
     */
    public function ResetCommandTimeout() {}

}
