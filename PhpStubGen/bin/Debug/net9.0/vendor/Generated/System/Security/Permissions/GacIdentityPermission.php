<?php
declare(strict_types=1);

namespace System\Security\Permissions;

/**
 * Stub generated from .NET type System.Security.Permissions.GacIdentityPermission
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines the identity permission for files originating in the global assembly cache. This class cannot be inherited.
 */
class GacIdentityPermission extends \System\Security\CodeAccessPermission
{
    /**
     * Creates and returns an identical copy of the current permission.
     * @return \System\Security\IPermission A copy of the current permission.
     */
    public function Copy() {}

    /**
     * Creates a permission from an XML encoding.
     * @param \System\Security\SecurityElement $securityElement A  that contains the XML encoding to use to create the permission.
     * @return void
     */
    public function FromXml($securityElement) {}

    /**
     * Creates and returns a permission that is the intersection of the current permission and the specified permission.
     * @param \System\Security\IPermission $target A permission to intersect with the current permission. It must be of the same type as the current permission.
     * @return \System\Security\IPermission A new permission that represents the intersection of the current permission and the specified permission. The new permission is  if the intersection is empty.
     */
    public function Intersect($target) {}

    /**
     * Indicates whether the current permission is a subset of the specified permission.
     * @param \System\Security\IPermission $target A permission object to test for the subset relationship. The permission must be of the same type as the current permission.
     * @return bool if the current permission is a subset of the specified permission; otherwise, .
     */
    public function IsSubsetOf($target) {}

    /**
     * Creates an XML encoding of the permission and its current state.
     * @return \System\Security\SecurityElement A  that represents the XML encoding of the permission, including any state information.
     */
    public function ToXml() {}

    /**
     * Creates and returns a permission that is the union of the current permission and the specified permission.
     * @param \System\Security\IPermission $target A permission to combine with the current permission. It must be of the same type as the current permission.
     * @return \System\Security\IPermission A new permission that represents the union of the current permission and the specified permission.
     */
    public function Union($target) {}

}
