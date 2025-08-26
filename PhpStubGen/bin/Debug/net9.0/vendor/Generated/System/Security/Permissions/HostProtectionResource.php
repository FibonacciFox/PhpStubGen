<?php
declare(strict_types=1);

namespace System\Security\Permissions;

/**
 * Stub generated from .NET type System.Security.Permissions.HostProtectionResource
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Specifies categories of functionality potentially harmful to the host if invoked by a method or class.
 */
class HostProtectionResource
{
    public const int None = 0;
    public const int Synchronization = 1;
    public const int SharedState = 2;
    public const int ExternalProcessMgmt = 4;
    public const int SelfAffectingProcessMgmt = 8;
    public const int ExternalThreading = 16;
    public const int SelfAffectingThreading = 32;
    public const int SecurityInfrastructure = 64;
    public const int UI = 128;
    public const int MayLeakOnAbort = 256;
    public const int All = 511;
}
