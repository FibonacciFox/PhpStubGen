<?php
declare(strict_types=1);

namespace System\Data\SqlClient;

/**
 * Stub generated from .NET type System.Data.SqlClient.SqlNotificationSource
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Indicates the source of the notification received by the dependency event handler.
 */
class SqlNotificationSource
{
    public const int Data = 0;
    public const int Timeout = 1;
    public const int Object = 2;
    public const int Database = 3;
    public const int System = 4;
    public const int Statement = 5;
    public const int Environment = 6;
    public const int Execution = 7;
    public const int Owner = 8;
    public const int Client = -2;
    public const int Unknown = -1;
}
