<?php
declare(strict_types=1);

namespace System\Security\Permissions;

/**
 * Stub generated from .NET type System.Security.Permissions.RegistryPermissionAccess
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Specifies the permitted access to registry keys and values.
 */
class RegistryPermissionAccess
{
    public const int NoAccess = 0;
    public const int Read = 1;
    public const int Write = 2;
    public const int Create = 4;
    public const int AllAccess = 7;
}
