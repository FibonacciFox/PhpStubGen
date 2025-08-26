<?php
declare(strict_types=1);

namespace System\Security;

/**
 * Stub generated from .NET type System.Security.HostSecurityManagerOptions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Specifies the security policy components to be used by the host security manager.
 */
class HostSecurityManagerOptions
{
    public const int None = 0;
    public const int HostAppDomainEvidence = 1;
    public const int HostPolicyLevel = 2;
    public const int HostAssemblyEvidence = 4;
    public const int HostDetermineApplicationTrust = 8;
    public const int HostResolvePolicy = 16;
    public const int AllFlags = 31;
}
