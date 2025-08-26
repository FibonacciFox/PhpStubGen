<?php
declare(strict_types=1);

namespace System\Security\Permissions;

/**
 * Stub generated from .NET type System.Security.Permissions.KeyContainerPermissionFlags
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Specifies the type of key container access allowed.
 */
class KeyContainerPermissionFlags
{
    public const int NoFlags = 0;
    public const int Create = 1;
    public const int Open = 2;
    public const int Delete = 4;
    public const int Import = 16;
    public const int Export = 32;
    public const int Sign = 256;
    public const int Decrypt = 512;
    public const int ViewAcl = 4096;
    public const int ChangeAcl = 8192;
    public const int AllFlags = 13111;
}
