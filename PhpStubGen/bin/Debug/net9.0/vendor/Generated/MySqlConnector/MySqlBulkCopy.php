<?php
declare(strict_types=1);

namespace MySqlConnector;

/**
 * Stub generated from .NET type MySqlConnector.MySqlBulkCopy
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * lets you efficiently load a MySQL Server table with data from another source. It is similar to the SqlBulkCopy class for SQL Server.Due to security features in MySQL Server, the connection string must have AllowLoadLocalInfile=true in order to use this class.For data that is in CSV or TSV format, use  to bulk load the file.Example code: // NOTE: to copy data between tables in the same database, use INSERT ... SELECT // https://dev.mysql.com/doc/refman/8.0/en/insert-select.html var dataTable = GetDataTableFromExternalSource();  // open the connection using var connection = new MySqlConnection("...;AllowLoadLocalInfile=True"); await connection.OpenAsync();  // bulk copy the data var bulkCopy = new MySqlBulkCopy(connection); bulkCopy.DestinationTableName = "some_table_name"; var result = await bulkCopy.WriteToServerAsync(dataTable);  // check for problems if (result.Warnings.Count != 0) { /* handle potential data loss warnings *∕ }
 */
class MySqlBulkCopy
{
    /**
     * @var int
     * The number of seconds for the operation to complete before it times out, or 0 for no timeout.
     */
    public $BulkCopyTimeout;

    /**
     * @var string
     * The name of the table to insert rows into.
     */
    public $DestinationTableName;

    /**
     * @var int
     * If non-zero, this specifies the number of rows to be processed before generating a notification event.
     */
    public $NotifyAfter;

    /**
     * @var int
     * Returns the number of rows that were copied (after WriteToServer(Async) finishes).
     */
    public $RowsCopied;

    /**
     * @var \Pchp\Core\ClrEvent
     * This event is raised every time that the number of rows specified by the  property have been processed.
     * Use: $hook = $this->MySqlRowsCopied->add(callable $callback);
     */
    public $MySqlRowsCopied;

    /**
     * @method \MySqlConnector\MySqlBulkCopyResult WriteToServer(\System\Data\IDataReader $dataReader)
     */
    /**
     * Copies all rows in the supplied  to the destination table specified by the property of the  object.
     * @param \System\Data\DataTable $dataTable The  to copy.
     * @return \MySqlConnector\MySqlBulkCopyResult A  with the result of the bulk copy operation.
     */
    public function WriteToServer($dataTable) {}

}
