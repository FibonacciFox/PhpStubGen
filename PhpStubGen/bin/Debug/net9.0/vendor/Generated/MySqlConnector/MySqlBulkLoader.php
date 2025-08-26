<?php
declare(strict_types=1);

namespace MySqlConnector;

/**
 * Stub generated from .NET type MySqlConnector.MySqlBulkLoader
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * lets you efficiently load a MySQL Server Table with data from a CSV or TSV file or .Example code: using var connection = new MySqlConnection("...;AllowLoadLocalInfile=True"); await connection.OpenAsync(); var bulkLoader = new MySqlBulkLoader(connection) {  FileName = @"C:\Path\To\file.csv",  TableName = "destination",  CharacterSet = "UTF8",  NumberOfLinesToSkip = 1,  FieldTerminator = ",",  FieldQuotationCharacter = '"',  FieldQuotationOptional = true,  Local = true, } var rowCount = await bulkLoader.LoadAsync();
 */
class MySqlBulkLoader
{
    /**
     * @var string
     * (Optional) The character set of the source data. By default, the database's character set is used.
     */
    public $CharacterSet;

    /**
     * @var \MySqlConnector\MySqlBulkLoaderConflictOption
     * A  value that specifies how conflicts are resolved (default ).
     */
    public $ConflictOption;

    /**
     * @var \MySqlConnector\MySqlConnection
     * The  to use.
     */
    public $Connection;

    /**
     * @var \System\Char
     * (Optional) The character used to escape instances of  within field values.
     */
    public $EscapeCharacter;

    /**
     * @var \System\Char
     * (Optional) The character used to enclose fields in the source data.
     */
    public $FieldQuotationCharacter;

    /**
     * @var bool
     * Whether quoting fields is optional (default false).
     */
    public $FieldQuotationOptional;

    /**
     * @var string
     * (Optional) The string fields are terminated with.
     */
    public $FieldTerminator;

    /**
     * @var string
     * The name of the local (if  is true) or remote (otherwise) file to load. Either this or  must be set.
     */
    public $FileName;

    /**
     * @var string
     * (Optional) A prefix in each line that should be skipped when loading.
     */
    public $LinePrefix;

    /**
     * @var string
     * (Optional) The string lines are terminated with.
     */
    public $LineTerminator;

    /**
     * @var bool
     * Whether a local file is being used (default true).
     */
    public $Local;

    /**
     * @var int
     * The number of lines to skip at the beginning of the file (default 0).
     */
    public $NumberOfLinesToSkip;

    /**
     * @var \MySqlConnector\MySqlBulkLoaderPriority
     * A  giving the priority to load with (default ).
     */
    public $Priority;

    /**
     * @var \System\IO\Stream
     * A  containing the data to load. Either this or  must be set. The  property must be true if this is set.
     */
    public $SourceStream;

    /**
     * @var string
     * The name of the table to load into. If this is a reserved word or contains spaces, it must be quoted.
     */
    public $TableName;

    /**
     * @var int
     * The timeout (in milliseconds) to use.
     */
    public $Timeout;

    /**
     * Loads all data in the source file or stream into the destination table.
     * @return int The number of rows inserted.
     */
    public function Load() {}

}
