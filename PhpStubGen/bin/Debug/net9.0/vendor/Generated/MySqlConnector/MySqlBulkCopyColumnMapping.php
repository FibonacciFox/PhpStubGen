<?php
declare(strict_types=1);

namespace MySqlConnector;

/**
 * Stub generated from .NET type MySqlConnector.MySqlBulkCopyColumnMapping
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Use  to specify how to map columns in the source data to columns in the destination table when using .Set  to the index of the source column to map. Set  to either the name of a column in the destination table, or the name of a user-defined variable. If a user-defined variable, you can use  to specify a MySQL expression that assigns its value to destination column.Source columns that don't have an entry in  will be ignored (unless the  collection is empty, in which case all columns will be mapped one-to-one).MySqlConnector will transmit all binary data as hex, so any expression that operates on it must decode it with the UNHEX function first. (This will be performed automatically if no is specified, but will be necessary to specify manually for more complex expressions.)Example code: new MySqlBulkCopyColumnMapping { SourceOrdinal = 2, DestinationColumn = "user_name", }, new MySqlBulkCopyColumnMapping { SourceOrdinal = 0, DestinationColumn = "@tmp", Expression = "column_value = @tmp * 2", },
 */
class MySqlBulkCopyColumnMapping
{
    /**
     * @var int
     * The ordinal position of the source column to map from.
     */
    public $SourceOrdinal;

    /**
     * @var string
     * The name of the destination column to copy to. To use an expression, this should be the name of a unique user-defined variable.
     */
    public $DestinationColumn;

    /**
     * @var string
     * An optional expression for setting a destination column. To use an expression, the  should be set to the name of a user-defined variable and this expression should set a column using that variable.
     */
    public $Expression;

}
