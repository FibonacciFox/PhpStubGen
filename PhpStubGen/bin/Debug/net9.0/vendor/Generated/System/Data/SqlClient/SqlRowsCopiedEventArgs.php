<?php
declare(strict_types=1);

namespace System\Data\SqlClient;

/**
 * Stub generated from .NET type System.Data.SqlClient.SqlRowsCopiedEventArgs
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents the set of arguments passed to the .
 */
class SqlRowsCopiedEventArgs extends \System\EventArgs
{
    /**
     * @var bool
     * Gets or sets a value that indicates whether the bulk copy operation should be aborted.
     */
    public $Abort;

    /**
     * @var int
     * Gets a value that returns the number of rows copied during the current bulk copy operation.
     */
    public $RowsCopied;

}
