<?php
declare(strict_types=1);

namespace System\Data\SqlClient;

/**
 * Stub generated from .NET type System.Data.SqlClient.SqlBulkCopyColumnMapping
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines the mapping between a column in a  instance's data source and a column in the instance's destination table.
 */
class SqlBulkCopyColumnMapping
{
    /**
     * @var string
     * Name of the column being mapped in the destination database table.
     */
    public $DestinationColumn;

    /**
     * @var int
     * Ordinal value of the destination column within the destination table.
     */
    public $DestinationOrdinal;

    /**
     * @var string
     * Name of the column being mapped in the data source.
     */
    public $SourceColumn;

    /**
     * @var int
     * The ordinal position of the source column within the data source.
     */
    public $SourceOrdinal;

}
