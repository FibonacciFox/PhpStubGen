<?php
declare(strict_types=1);

namespace System\Security\Permissions;

/**
 * Stub generated from .NET type System.Security.Permissions.ResourcePermissionBase
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Allows control of code access security permissions.
 */
abstract class ResourcePermissionBase extends \System\Security\CodeAccessPermission implements \System\Security\Permissions\IUnrestrictedPermission
{
    /**
     * Creates and returns an identical copy of the current permission object.
     * @return \System\Security\IPermission A copy of the current permission object.
     */
    public function Copy() {}

    /**
     * Reconstructs a security object with a specified state from an XML encoding.
     * @param \System\Security\SecurityElement $securityElement The XML encoding to use to reconstruct the security object.
     * @return void
     */
    public function FromXml($securityElement) {}

    /**
     * Creates and returns a permission object that is the intersection of the current permission object and a target permission object.
     * @param \System\Security\IPermission $target A permission object of the same type as the current permission object.
     * @return \System\Security\IPermission A new permission object that represents the intersection of the current object and the specified target. This object is  if the intersection is empty.
     */
    public function Intersect($target) {}

    /**
     * Determines whether the current permission object is a subset of the specified permission.
     * @param \System\Security\IPermission $target A permission object that is to be tested for the subset relationship.
     * @return bool if the current permission object is a subset of the specified permission object; otherwise, .
     */
    public function IsSubsetOf($target) {}

    /**
     * Gets a value indicating whether the permission is unrestricted.
     * @return bool if permission is unrestricted; otherwise, .
     */
    public function IsUnrestricted() {}

    /**
     * Creates and returns an XML encoding of the security object and its current state.
     * @return \System\Security\SecurityElement An XML encoding of the security object, including any state information.
     */
    public function ToXml() {}

    /**
     * Creates a permission object that combines the current permission object and the target permission object.
     * @param \System\Security\IPermission $target A permission object to combine with the current permission object. It must be of the same type as the current permission object.
     * @return \System\Security\IPermission A new permission object that represents the union of the current permission object and the specified permission object.
     */
    public function Union($target) {}

}
