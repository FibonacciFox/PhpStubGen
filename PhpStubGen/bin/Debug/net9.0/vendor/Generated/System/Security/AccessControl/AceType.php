<?php
declare(strict_types=1);

namespace System\Security\AccessControl;

/**
 * Stub generated from .NET type System.Security.AccessControl.AceType
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines the available access control entry (ACE) types.
 */
class AceType
{
    public const int AccessAllowed = 0;
    public const int AccessDenied = 1;
    public const int SystemAudit = 2;
    public const int SystemAlarm = 3;
    public const int AccessAllowedCompound = 4;
    public const int AccessAllowedObject = 5;
    public const int AccessDeniedObject = 6;
    public const int SystemAuditObject = 7;
    public const int SystemAlarmObject = 8;
    public const int AccessAllowedCallback = 9;
    public const int AccessDeniedCallback = 10;
    public const int AccessAllowedCallbackObject = 11;
    public const int AccessDeniedCallbackObject = 12;
    public const int SystemAuditCallback = 13;
    public const int SystemAlarmCallback = 14;
    public const int SystemAuditCallbackObject = 15;
    public const int SystemAlarmCallbackObject = 16;
    public const int MaxDefinedAceType = 16;
}
