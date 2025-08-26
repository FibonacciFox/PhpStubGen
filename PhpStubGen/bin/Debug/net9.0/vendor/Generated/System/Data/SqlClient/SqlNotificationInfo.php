<?php
declare(strict_types=1);

namespace System\Data\SqlClient;

/**
 * Stub generated from .NET type System.Data.SqlClient.SqlNotificationInfo
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * This enumeration provides additional information about the different notifications that can be received by the dependency event handler.
 */
class SqlNotificationInfo
{
    public const int Truncate = 0;
    public const int Insert = 1;
    public const int Update = 2;
    public const int Delete = 3;
    public const int Drop = 4;
    public const int Alter = 5;
    public const int Restart = 6;
    public const int Error = 7;
    public const int Query = 8;
    public const int Invalid = 9;
    public const int Options = 10;
    public const int Isolation = 11;
    public const int Expired = 12;
    public const int Resource = 13;
    public const int PreviousFire = 14;
    public const int TemplateLimit = 15;
    public const int Merge = 16;
    public const int AlreadyChanged = -2;
    public const int Unknown = -1;
}
