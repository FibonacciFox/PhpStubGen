<?php
declare(strict_types=1);

namespace System\Security\Permissions;

/**
 * Stub generated from .NET type System.Security.Permissions.ReflectionPermissionFlag
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Specifies the permitted use of the  and  namespaces.
 */
class ReflectionPermissionFlag
{
    public const int NoFlags = 0;
    public const int TypeInformation = 1;
    public const int MemberAccess = 2;
    public const int ReflectionEmit = 4;
    public const int AllFlags = 7;
    public const int RestrictedMemberAccess = 8;
}
