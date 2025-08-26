<?php
declare(strict_types=1);

namespace System\Security\Permissions;

/**
 * Stub generated from .NET type System.Security.Permissions.IsolatedStorageContainment
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Specifies the permitted use of isolated storage.
 */
class IsolatedStorageContainment
{
    public const int None = 0;
    public const int DomainIsolationByUser = 16;
    public const int ApplicationIsolationByUser = 21;
    public const int AssemblyIsolationByUser = 32;
    public const int DomainIsolationByMachine = 48;
    public const int AssemblyIsolationByMachine = 64;
    public const int ApplicationIsolationByMachine = 69;
    public const int DomainIsolationByRoamingUser = 80;
    public const int AssemblyIsolationByRoamingUser = 96;
    public const int ApplicationIsolationByRoamingUser = 101;
    public const int AdministerIsolatedStorageByUser = 112;
    public const int UnrestrictedIsolatedStorage = 240;
}
