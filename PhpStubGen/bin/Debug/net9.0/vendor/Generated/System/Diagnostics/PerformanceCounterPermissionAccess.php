<?php
declare(strict_types=1);

namespace System\Diagnostics;

/**
 * Stub generated from .NET type System.Diagnostics.PerformanceCounterPermissionAccess
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines access levels used by  permission classes.
 */
class PerformanceCounterPermissionAccess
{
    public const int None = 0;
    public const int Browse = 1;
    public const int Read = 1;
    public const int Write = 2;
    public const int Instrument = 3;
    public const int Administer = 7;
}
