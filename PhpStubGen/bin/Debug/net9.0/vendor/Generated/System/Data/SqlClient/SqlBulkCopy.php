<?php
declare(strict_types=1);

namespace System\Data\SqlClient;

/**
 * Stub generated from .NET type System.Data.SqlClient.SqlBulkCopy
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Lets you efficiently bulk load a SQL Server table with data from another source.
 */
class SqlBulkCopy implements \System\IDisposable
{
    /**
     * @var int
     * Number of rows in each batch. At the end of each batch, the rows in the batch are sent to the server.
     */
    public $BatchSize;

    /**
     * @var int
     * Number of seconds for the operation to complete before it times out.
     */
    public $BulkCopyTimeout;

    /**
     * @var \System\Data\SqlClient\SqlBulkCopyColumnMappingCollection
     * Returns a collection of  items. Column mappings define the relationships between columns in the data source and columns in the destination.
     */
    public $ColumnMappings;

    /**
     * @var string
     * Name of the destination table on the server.
     */
    public $DestinationTableName;

    /**
     * @var bool
     * Enables or disables a  object to stream data from an  object.
     */
    public $EnableStreaming;

    /**
     * @var int
     * Defines the number of rows to be processed before generating a notification event.
     */
    public $NotifyAfter;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs every time that the number of rows specified by the  property have been processed.
     * Use: $hook = $this->SqlRowsCopied->add(callable $callback);
     */
    public $SqlRowsCopied;

    /**
     * @method void WriteToServer(array $rows)
     * @method void WriteToServer(\System\Data\DataTable $table)
     * @method void WriteToServer(\System\Data\DataTable $table, \System\Data\DataRowState $rowState)
     * @method void WriteToServer(\System\Data\IDataReader $reader)
     * @method \System\Threading\Tasks\Task WriteToServerAsync(\System\Data\Common\DbDataReader $reader, \System\Threading\CancellationToken $cancellationToken)
     * @method \System\Threading\Tasks\Task WriteToServerAsync(array $rows)
     * @method \System\Threading\Tasks\Task WriteToServerAsync(array $rows, \System\Threading\CancellationToken $cancellationToken)
     * @method \System\Threading\Tasks\Task WriteToServerAsync(\System\Data\DataTable $table)
     * @method \System\Threading\Tasks\Task WriteToServerAsync(\System\Data\DataTable $table, \System\Data\DataRowState $rowState)
     * @method \System\Threading\Tasks\Task WriteToServerAsync(\System\Data\DataTable $table, \System\Data\DataRowState $rowState, \System\Threading\CancellationToken $cancellationToken)
     * @method \System\Threading\Tasks\Task WriteToServerAsync(\System\Data\DataTable $table, \System\Threading\CancellationToken $cancellationToken)
     * @method \System\Threading\Tasks\Task WriteToServerAsync(\System\Data\IDataReader $reader)
     * @method \System\Threading\Tasks\Task WriteToServerAsync(\System\Data\IDataReader $reader, \System\Threading\CancellationToken $cancellationToken)
     */
    /**
     * Closes the  instance.
     * @return void
     */
    public function Close() {}

    /**
     * Copies all rows from the supplied  array to a destination table specified by the  property of the  object.
     * @param \System\Data\Common\DbDataReader $reader A  whose rows will be copied to the destination table.
     * @return void
     */
    public function WriteToServer($reader) {}

    /**
     * The asynchronous version of , which copies all rows from the supplied  array to a destination table specified by the  property of the  object.
     * @param \System\Data\Common\DbDataReader $reader A  whose rows will be copied to the destination table.
     * @return \System\Threading\Tasks\Task A task representing the asynchronous operation.
     */
    public function WriteToServerAsync($reader) {}

    /**
     * @return void
     */
    public function Dispose() {}

}
