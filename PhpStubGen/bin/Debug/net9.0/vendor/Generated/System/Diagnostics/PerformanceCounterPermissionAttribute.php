<?php
declare(strict_types=1);

namespace System\Diagnostics;

/**
 * Stub generated from .NET type System.Diagnostics.PerformanceCounterPermissionAttribute
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Allows declarative performance counter permission checks.
 */
class PerformanceCounterPermissionAttribute extends \System\Security\Permissions\CodeAccessSecurityAttribute
{
    /**
     * @var string
     * Gets or sets the name of the performance counter category.
     */
    public $CategoryName;

    /**
     * @var string
     * Gets or sets the computer name for the performance counter.
     */
    public $MachineName;

    /**
     * @var \System\Diagnostics\PerformanceCounterPermissionAccess
     * Gets or sets the access levels used in the permissions request.
     */
    public $PermissionAccess;

    /**
     * Creates the permission based on the requested access levels that are set through the  property on the attribute.
     * @return \System\Security\IPermission An  that represents the created permission.
     */
    public function CreatePermission() {}

}
