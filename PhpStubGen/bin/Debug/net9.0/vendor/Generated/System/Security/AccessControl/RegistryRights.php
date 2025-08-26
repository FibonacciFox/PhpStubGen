<?php
declare(strict_types=1);

namespace System\Security\AccessControl;

/**
 * Stub generated from .NET type System.Security.AccessControl.RegistryRights
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Specifies the access control rights that can be applied to registry objects.
 */
class RegistryRights
{
    public const int QueryValues = 1;
    public const int SetValue = 2;
    public const int CreateSubKey = 4;
    public const int EnumerateSubKeys = 8;
    public const int Notify = 16;
    public const int CreateLink = 32;
    public const int Delete = 65536;
    public const int ReadPermissions = 131072;
    public const int WriteKey = 131078;
    public const int ExecuteKey = 131097;
    public const int ReadKey = 131097;
    public const int ChangePermissions = 262144;
    public const int TakeOwnership = 524288;
    public const int FullControl = 983103;
}
