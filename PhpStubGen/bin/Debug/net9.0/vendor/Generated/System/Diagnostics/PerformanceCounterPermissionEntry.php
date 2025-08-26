<?php
declare(strict_types=1);

namespace System\Diagnostics;

/**
 * Stub generated from .NET type System.Diagnostics.PerformanceCounterPermissionEntry
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines the smallest unit of a code access security permission that is set for a .
 */
class PerformanceCounterPermissionEntry
{
    /**
     * @var string
     * Gets the name of the performance counter category (performance object).
     */
    public $CategoryName;

    /**
     * @var string
     * Gets the name of the server on which the category of the performance counter resides.
     */
    public $MachineName;

    /**
     * @var \System\Diagnostics\PerformanceCounterPermissionAccess
     * Gets the permission access level of the entry.
     */
    public $PermissionAccess;

}
