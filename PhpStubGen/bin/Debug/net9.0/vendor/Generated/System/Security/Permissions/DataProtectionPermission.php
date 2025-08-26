<?php
declare(strict_types=1);

namespace System\Security\Permissions;

/**
 * Stub generated from .NET type System.Security.Permissions.DataProtectionPermission
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Controls the ability to access encrypted data and memory. This class cannot be inherited.
 */
class DataProtectionPermission extends \System\Security\CodeAccessPermission implements \System\Security\Permissions\IUnrestrictedPermission
{
    /**
     * @var \System\Security\Permissions\DataProtectionPermissionFlags
     * Gets or sets the data and memory protection flags.
     */
    public $Flags;

    /**
     * Returns a value indicating whether the current permission is unrestricted.
     * @return bool if the current permission is unrestricted; otherwise, .
     */
    public function IsUnrestricted() {}

    /**
     * Creates and returns an identical copy of the current permission.
     * @return \System\Security\IPermission A copy of the current permission.
     */
    public function Copy() {}

    /**
     * Creates a permission that is the union of the current permission and the specified permission.
     * @param \System\Security\IPermission $target A permission to combine with the current permission. It must be of the same type as the current permission.
     * @return \System\Security\IPermission A new permission that represents the union of the current permission and the specified permission.
     */
    public function Union($target) {}

    /**
     * Creates and returns a permission that is the intersection of the current permission and the specified permission.
     * @param \System\Security\IPermission $target A permission to intersect with the current permission. It must be the same type as the current permission.
     * @return \System\Security\IPermission A new permission that represents the intersection of the current permission and the specified permission. This new permission is  if the intersection is empty.
     */
    public function Intersect($target) {}

    /**
     * Determines whether the current permission is a subset of the specified permission.
     * @param \System\Security\IPermission $target A permission to test for the subset relationship. This permission must be the same type as the current permission.
     * @return bool if the current permission is a subset of the specified permission; otherwise, .
     */
    public function IsSubsetOf($target) {}

    /**
     * Reconstructs a permission with a specific state from an XML encoding.
     * @param \System\Security\SecurityElement $securityElement A  that contains the XML encoding used to reconstruct the permission.
     * @return void
     */
    public function FromXml($securityElement) {}

    /**
     * Creates an XML encoding of the permission and its current state.
     * @return \System\Security\SecurityElement An XML encoding of the permission, including state information.
     */
    public function ToXml() {}

}
