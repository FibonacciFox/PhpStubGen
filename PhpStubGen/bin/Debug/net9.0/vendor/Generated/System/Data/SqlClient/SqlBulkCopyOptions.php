<?php
declare(strict_types=1);

namespace System\Data\SqlClient;

/**
 * Stub generated from .NET type System.Data.SqlClient.SqlBulkCopyOptions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Bitwise flag that specifies one or more options to use with an instance of .
 */
class SqlBulkCopyOptions
{
    public const int Default = 0;
    public const int KeepIdentity = 1;
    public const int CheckConstraints = 2;
    public const int TableLock = 4;
    public const int KeepNulls = 8;
    public const int FireTriggers = 16;
    public const int UseInternalTransaction = 32;
}
