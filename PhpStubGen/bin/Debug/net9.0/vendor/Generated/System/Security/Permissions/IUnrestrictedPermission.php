<?php
declare(strict_types=1);

namespace System\Security\Permissions;

/**
 * Stub generated from .NET type System.Security.Permissions.IUnrestrictedPermission
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Allows a permission to expose an unrestricted state.
 */
interface IUnrestrictedPermission
{
    /**
     * Returns a value indicating whether unrestricted access to the resource protected by the permission is allowed.
     * @return bool if unrestricted use of the resource protected by the permission is allowed; otherwise, .
     */
    public function IsUnrestricted();

}
