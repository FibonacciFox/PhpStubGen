<?php
declare(strict_types=1);

namespace System\Security\Permissions;

/**
 * Stub generated from .NET type System.Security.Permissions.RegistryPermission
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Controls the ability to access registry variables. This class cannot be inherited.
 */
class RegistryPermission extends \System\Security\CodeAccessPermission implements \System\Security\Permissions\IUnrestrictedPermission
{
    /**
     * @method void AddPathList(\System\Security\Permissions\RegistryPermissionAccess $access, \System\Security\AccessControl\AccessControlActions $actions, string $pathList)
     */
    /**
     * Adds access for the specified registry variables to the existing state of the permission.
     * @param \System\Security\Permissions\RegistryPermissionAccess $access One of the  values.
     * @param string $pathList A list of registry variables (semicolon-separated).
     * @return void
     */
    public function AddPathList($access, $pathList) {}

    /**
     * Creates and returns an identical copy of the current permission.
     * @return \System\Security\IPermission A copy of the current permission.
     */
    public function Copy() {}

    /**
     * Reconstructs a permission with a specified state from an XML encoding.
     * @param \System\Security\SecurityElement $elem The XML encoding to use to reconstruct the permission.
     * @return void
     */
    public function FromXml($elem) {}

    /**
     * Gets paths for all registry variables with the specified .
     * @param \System\Security\Permissions\RegistryPermissionAccess $access One of the  values that represents a single type of registry variable access.
     * @return string A list of the registry variables (semicolon-separated) with the specified .
     */
    public function GetPathList($access) {}

    /**
     * Creates and returns a permission that is the intersection of the current permission and the specified permission.
     * @param \System\Security\IPermission $target A permission to intersect with the current permission. It must be of the same type as the current permission.
     * @return \System\Security\IPermission A new permission that represents the intersection of the current permission and the specified permission. This new permission is  if the intersection is empty.
     */
    public function Intersect($target) {}

    /**
     * Determines whether the current permission is a subset of the specified permission.
     * @param \System\Security\IPermission $target A permission that is to be tested for the subset relationship. This permission must be of the same type as the current permission.
     * @return bool if the current permission is a subset of the specified permission; otherwise, .
     */
    public function IsSubsetOf($target) {}

    /**
     * Returns a value indicating whether the current permission is unrestricted.
     * @return bool if the current permission is unrestricted; otherwise, .
     */
    public function IsUnrestricted() {}

    /**
     * Sets new access for the specified registry variable names to the existing state of the permission.
     * @param \System\Security\Permissions\RegistryPermissionAccess $access One of the  values.
     * @param string $pathList A list of registry variables (semicolon-separated).
     * @return void
     */
    public function SetPathList($access, $pathList) {}

    /**
     * Creates an XML encoding of the permission and its current state.
     * @return \System\Security\SecurityElement An XML encoding of the permission, including any state information.
     */
    public function ToXml() {}

    /**
     * Creates a permission that is the union of the current permission and the specified permission.
     * @param \System\Security\IPermission $other A permission to combine with the current permission. It must be of the same type as the current permission.
     * @return \System\Security\IPermission A new permission that represents the union of the current permission and the specified permission.
     */
    public function Union($other) {}

}
