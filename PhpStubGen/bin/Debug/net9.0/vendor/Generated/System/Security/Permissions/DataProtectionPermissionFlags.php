<?php
declare(strict_types=1);

namespace System\Security\Permissions;

/**
 * Stub generated from .NET type System.Security.Permissions.DataProtectionPermissionFlags
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Specifies the access permissions for encrypting data and memory.
 */
class DataProtectionPermissionFlags
{
    public const int NoFlags = 0;
    public const int ProtectData = 1;
    public const int UnprotectData = 2;
    public const int ProtectMemory = 4;
    public const int UnprotectMemory = 8;
    public const int AllFlags = 15;
}
