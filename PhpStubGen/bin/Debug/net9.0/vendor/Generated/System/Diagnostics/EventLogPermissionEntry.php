<?php
declare(strict_types=1);

namespace System\Diagnostics;

/**
 * Stub generated from .NET type System.Diagnostics.EventLogPermissionEntry
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines the smallest unit of a code access security permission that is set for an .
 */
class EventLogPermissionEntry
{
    /**
     * @var string
     * Gets the name of the computer on which to read or write events.
     */
    public $MachineName;

    /**
     * @var \System\Diagnostics\EventLogPermissionAccess
     * Gets the permission access levels used in the permissions request.
     */
    public $PermissionAccess;

}
