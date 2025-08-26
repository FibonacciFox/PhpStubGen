<?php
declare(strict_types=1);

namespace System\ServiceProcess;

/**
 * Stub generated from .NET type System.ServiceProcess.ServiceControllerPermissionEntry
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines the smallest unit of a code access security permission that is set for a .
 */
class ServiceControllerPermissionEntry
{
    /**
     * @var string
     * Gets the name of the computer on which the service resides.
     */
    public $MachineName;

    /**
     * @var \System\ServiceProcess\ServiceControllerPermissionAccess
     * Gets the access levels used in the permissions request.
     */
    public $PermissionAccess;

    /**
     * @var string
     * Gets the short name that identifies the service to the system.
     */
    public $ServiceName;

}
