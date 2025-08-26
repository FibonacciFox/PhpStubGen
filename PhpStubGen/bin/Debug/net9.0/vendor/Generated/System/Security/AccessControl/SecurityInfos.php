<?php
declare(strict_types=1);

namespace System\Security\AccessControl;

/**
 * Stub generated from .NET type System.Security.AccessControl.SecurityInfos
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Specifies the section of a security descriptor to be queried or set.
 */
class SecurityInfos
{
    public const int Owner = 1;
    public const int Group = 2;
    public const int DiscretionaryAcl = 4;
    public const int SystemAcl = 8;
}
