<?php
declare(strict_types=1);

namespace System\Security\Permissions;

/**
 * Stub generated from .NET type System.Security.Permissions.EnvironmentPermission
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Controls access to system and user environment variables. This class cannot be inherited.
 */
class EnvironmentPermission extends \System\Security\CodeAccessPermission implements \System\Security\Permissions\IUnrestrictedPermission
{
    /**
     * Adds access for the specified environment variables to the existing state of the permission.
     * @param \System\Security\Permissions\EnvironmentPermissionAccess $flag One of the  values.
     * @param string $pathList A list of environment variables (semicolon-separated).
     * @return void
     */
    public function AddPathList($flag, $pathList) {}

    /**
     * Creates and returns an identical copy of the current permission.
     * @return \System\Security\IPermission A copy of the current permission.
     */
    public function Copy() {}

    /**
     * Reconstructs a permission with a specified state from an XML encoding.
     * @param \System\Security\SecurityElement $esd The XML encoding to use to reconstruct the permission.
     * @return void
     */
    public function FromXml($esd) {}

    /**
     * Gets all environment variables with the specified .
     * @param \System\Security\Permissions\EnvironmentPermissionAccess $flag One of the  values that represents a single type of environment variable access.
     * @return string A list of environment variables (semicolon-separated) for the selected flag.
     */
    public function GetPathList($flag) {}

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
     * Sets the specified access to the specified environment variables to the existing state of the permission.
     * @param \System\Security\Permissions\EnvironmentPermissionAccess $flag One of the  values.
     * @param string $pathList A list of environment variables (semicolon-separated).
     * @return void
     */
    public function SetPathList($flag, $pathList) {}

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
