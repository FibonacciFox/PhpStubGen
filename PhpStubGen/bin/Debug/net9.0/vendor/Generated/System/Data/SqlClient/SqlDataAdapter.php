<?php
declare(strict_types=1);

namespace System\Data\SqlClient;

/**
 * Stub generated from .NET type System.Data.SqlClient.SqlDataAdapter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a set of data commands and a database connection that are used to fill the  and update a SQL Server database. This class cannot be inherited.
 */
class SqlDataAdapter extends \System\Data\Common\DbDataAdapter
{
    /**
     * @var \System\Data\SqlClient\SqlCommand
     * Gets or sets a Transact-SQL statement or stored procedure to delete records from the data set.
     */
    public $DeleteCommand;

    /**
     * @var \System\Data\SqlClient\SqlCommand
     * Gets or sets a Transact-SQL statement or stored procedure to insert new records into the data source.
     */
    public $InsertCommand;

    /**
     * @var \System\Data\SqlClient\SqlCommand
     * Gets or sets a Transact-SQL statement or stored procedure used to select records in the data source.
     */
    public $SelectCommand;

    /**
     * @var int
     * Gets or sets the number of rows that are processed in each round-trip to the server.
     */
    public $UpdateBatchSize;

    /**
     * @var \System\Data\SqlClient\SqlCommand
     * Gets or sets a Transact-SQL statement or stored procedure used to update records in the data source.
     */
    public $UpdateCommand;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs during  after a command is executed against the data source. The attempt to update is made, so the event fires.
     * Use: $hook = $this->RowUpdated->add(callable $callback);
     */
    public $RowUpdated;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs during  before a command is executed against the data source. The attempt to update is made, so the event fires.
     * Use: $hook = $this->RowUpdating->add(callable $callback);
     */
    public $RowUpdating;

}
