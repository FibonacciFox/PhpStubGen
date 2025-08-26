<?php
declare(strict_types=1);

namespace MySqlConnector;

/**
 * Stub generated from .NET type MySqlConnector.MySqlError
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * represents an error or warning that occurred during the execution of a SQL statement.
 */
class MySqlError
{
    /**
     * @var string
     * The error level. This comes from the MySQL Server. Possible values include Note, Warning, and Error.
     */
    public $Level;

    /**
     * @var int
     * The numeric error code. Prefer to use .
     */
    public $Code;

    /**
     * @var \MySqlConnector\MySqlErrorCode
     * The  for the error or warning.
     */
    public $ErrorCode;

    /**
     * @var string
     * A human-readable description of the error or warning.
     */
    public $Message;

}
