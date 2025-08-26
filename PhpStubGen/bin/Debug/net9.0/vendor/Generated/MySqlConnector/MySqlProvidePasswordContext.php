<?php
declare(strict_types=1);

namespace MySqlConnector;

/**
 * Stub generated from .NET type MySqlConnector.MySqlProvidePasswordContext
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides context for the  delegate.
 */
class MySqlProvidePasswordContext
{
    /**
     * @var string
     * The server to which MySqlConnector is connecting. This is a host name from the  option.
     */
    public $Server;

    /**
     * @var int
     * The server port. This corresponds to .
     */
    public $Port;

    /**
     * @var string
     * The user ID being used for authentication. This corresponds to .
     */
    public $UserId;

    /**
     * @var string
     * The optional initial database; this value may be the empty string. This corresponds to .
     */
    public $Database;

}
