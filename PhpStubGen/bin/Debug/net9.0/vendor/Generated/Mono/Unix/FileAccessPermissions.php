<?php
declare(strict_types=1);

namespace Mono\Unix;

/**
 * Stub generated from .NET type Mono.Unix.FileAccessPermissions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class FileAccessPermissions
{
    public const int OtherExecute = 1;
    public const int OtherWrite = 2;
    public const int OtherRead = 4;
    public const int OtherReadWriteExecute = 7;
    public const int GroupExecute = 8;
    public const int GroupWrite = 16;
    public const int GroupRead = 32;
    public const int GroupReadWriteExecute = 56;
    public const int UserExecute = 64;
    public const int UserWrite = 128;
    public const int UserRead = 256;
    public const int DefaultPermissions = 438;
    public const int UserReadWriteExecute = 448;
    public const int AllPermissions = 511;
}
