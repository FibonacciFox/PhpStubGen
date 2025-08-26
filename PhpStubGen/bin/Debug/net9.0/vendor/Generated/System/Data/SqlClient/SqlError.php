<?php
declare(strict_types=1);

namespace System\Data\SqlClient;

/**
 * Stub generated from .NET type System.Data.SqlClient.SqlError
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Collects information relevant to a warning or error returned by SQL Server.
 */
class SqlError
{
    /**
     * @var int
     * Gets the severity level of the error returned from SQL Server.
     */
    public $Class;

    /**
     * @var int
     * Gets the line number within the Transact-SQL command batch or stored procedure that contains the error.
     */
    public $LineNumber;

    /**
     * @var string
     * Gets the text describing the error.
     */
    public $Message;

    /**
     * @var int
     * Gets a number that identifies the type of error.
     */
    public $Number;

    /**
     * @var string
     * Gets the name of the stored procedure or remote procedure call (RPC) that generated the error.
     */
    public $Procedure;

    /**
     * @var string
     * Gets the name of the instance of SQL Server that generated the error.
     */
    public $Server;

    /**
     * @var string
     * Gets the name of the provider that generated the error.
     */
    public $Source;

    /**
     * @var int
     * Some error messages can be raised at multiple points in the code for the Database Engine. For example, an 1105 error can be raised for several different conditions. Each specific condition that raises an error assigns a unique state code.
     */
    public $State;

    /**
     * Gets the complete text of the error message.
     * @return string The complete text of the error.
     */
    public function ToString() {}

}
