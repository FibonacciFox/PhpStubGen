<?php
declare(strict_types=1);

namespace System\Security\AccessControl;

/**
 * Stub generated from .NET type System.Security.AccessControl.AceFlags
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Specifies the inheritance and auditing behavior of an access control entry (ACE).
 */
class AceFlags
{
    public const int None = 0;
    public const int ObjectInherit = 1;
    public const int ContainerInherit = 2;
    public const int NoPropagateInherit = 4;
    public const int InheritOnly = 8;
    public const int InheritanceFlags = 15;
    public const int Inherited = 16;
    public const int SuccessfulAccess = 64;
    public const int FailedAccess = 128;
    public const int AuditFlags = 192;
}
