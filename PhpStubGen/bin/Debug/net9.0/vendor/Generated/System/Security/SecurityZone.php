<?php
declare(strict_types=1);

namespace System\Security;

/**
 * Stub generated from .NET type System.Security.SecurityZone
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines the integer values corresponding to security zones used by security policy.
 */
class SecurityZone
{
    public const int MyComputer = 0;
    public const int Intranet = 1;
    public const int Trusted = 2;
    public const int Internet = 3;
    public const int Untrusted = 4;
    public const int NoZone = -1;
}
