<?php
declare(strict_types=1);

namespace MySqlConnector;

/**
 * Stub generated from .NET type MySqlConnector.MySqlConnectionProtocol
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Specifies the type of connection to make to the server.
 */
class MySqlConnectionProtocol
{
    public const int Sockets = 1;
    public const int Socket = 1;
    public const int Tcp = 1;
    public const int Pipe = 2;
    public const int NamedPipe = 2;
    public const int UnixSocket = 3;
    public const int Unix = 3;
    public const int SharedMemory = 4;
    public const int Memory = 4;
}
