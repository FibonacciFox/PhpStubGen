<?php
declare(strict_types=1);

namespace System\ServiceProcess;

/**
 * Stub generated from .NET type System.ServiceProcess.ServiceControllerPermissionAttribute
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Allows declarative service controller permission checks.
 */
class ServiceControllerPermissionAttribute extends \System\Security\Permissions\CodeAccessSecurityAttribute
{
    /**
     * @var string
     * Gets or sets the name of the computer on which the service resides.
     */
    public $MachineName;

    /**
     * @var \System\ServiceProcess\ServiceControllerPermissionAccess
     * Gets or sets the access levels used in the permissions request.
     */
    public $PermissionAccess;

    /**
     * @var string
     * Gets or sets the short name that identifies the service to the system.
     */
    public $ServiceName;

    /**
     * Creates the permission based on the requested access levels that are set through the  property on the attribute.
     * @return \System\Security\IPermission An  that represents the created permission.
     */
    public function CreatePermission() {}

}
