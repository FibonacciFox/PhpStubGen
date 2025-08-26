<?php
declare(strict_types=1);

namespace System\Security\AccessControl;

/**
 * Stub generated from .NET type System.Security.AccessControl.AccessControlSections
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Specifies which sections of a security descriptor to save or load.
 */
class AccessControlSections
{
    public const int None = 0;
    public const int Audit = 1;
    public const int Access = 2;
    public const int Owner = 4;
    public const int Group = 8;
    public const int All = 15;
}
