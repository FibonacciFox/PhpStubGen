<?php
declare(strict_types=1);

namespace System\Security\Permissions;

/**
 * Stub generated from .NET type System.Security.Permissions.StorePermissionFlags
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Specifies the permitted access to X.509 certificate stores.
 */
class StorePermissionFlags
{
    public const int NoFlags = 0;
    public const int CreateStore = 1;
    public const int DeleteStore = 2;
    public const int EnumerateStores = 4;
    public const int OpenStore = 16;
    public const int AddToStore = 32;
    public const int RemoveFromStore = 64;
    public const int EnumerateCertificates = 128;
    public const int AllFlags = 247;
}
