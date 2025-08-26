<?php
declare(strict_types=1);

namespace System\Diagnostics;

/**
 * Stub generated from .NET type System.Diagnostics.EventLogPermissionAttribute
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Allows declarative permission checks for event logging.
 */
class EventLogPermissionAttribute extends \System\Security\Permissions\CodeAccessSecurityAttribute
{
    /**
     * @var string
     * Gets or sets the name of the computer on which events might be read.
     */
    public $MachineName;

    /**
     * @var \System\Diagnostics\EventLogPermissionAccess
     * Gets or sets the access levels used in the permissions request.
     */
    public $PermissionAccess;

    /**
     * Creates the permission based on the  property and the requested access levels that are set through the  property on the attribute.
     * @return \System\Security\IPermission An  that represents the created permission.
     */
    public function CreatePermission() {}

}
