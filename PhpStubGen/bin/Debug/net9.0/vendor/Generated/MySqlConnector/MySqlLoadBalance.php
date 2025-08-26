<?php
declare(strict_types=1);

namespace MySqlConnector;

/**
 * Stub generated from .NET type MySqlConnector.MySqlLoadBalance
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class MySqlLoadBalance
{
    public const int RoundRobin = 0;
    public const int FailOver = 1;
    public const int Random = 2;
    public const int LeastConnections = 3;
}
