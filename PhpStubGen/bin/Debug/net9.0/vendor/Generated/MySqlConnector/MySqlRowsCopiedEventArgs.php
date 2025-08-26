<?php
declare(strict_types=1);

namespace MySqlConnector;

/**
 * Stub generated from .NET type MySqlConnector.MySqlRowsCopiedEventArgs
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class MySqlRowsCopiedEventArgs extends \System\EventArgs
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
