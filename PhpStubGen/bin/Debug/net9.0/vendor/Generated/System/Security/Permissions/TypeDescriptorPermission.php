<?php
declare(strict_types=1);

namespace System\Security\Permissions;

/**
 * Stub generated from .NET type System.Security.Permissions.TypeDescriptorPermission
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines partial-trust access to the  class.
 */
class TypeDescriptorPermission extends \System\Security\CodeAccessPermission implements \System\Security\Permissions\IUnrestrictedPermission
{
    /**
     * @var \System\Security\Permissions\TypeDescriptorPermissionFlags
     * Gets or sets the  for the type descriptor.
     */
    public $Flags;

    /**
     * When implemented by a derived class, creates and returns an identical copy of the current permission object.
     * @return \System\Security\IPermission A copy of the current permission object.
     */
    public function Copy() {}

    /**
     * When overridden in a derived class, reconstructs a security object with a specified state from an XML encoding.
     * @param \System\Security\SecurityElement $securityElement The XML encoding to use to reconstruct the security object.
     * @return void
     */
    public function FromXml($securityElement) {}

    /**
     * When implemented by a derived class, creates and returns a permission that is the intersection of the current permission and the specified permission.
     * @param \System\Security\IPermission $target A permission to intersect with the current permission. It must be of the same type as the current permission.
     * @return \System\Security\IPermission A new permission that represents the intersection of the current permission and the specified permission. This new permission is  if the intersection is empty.
     */
    public function Intersect($target) {}

    /**
     * When implemented by a derived class, determines whether the current permission is a subset of the specified permission.
     * @param \System\Security\IPermission $target A permission that is to be tested for the subset relationship. This permission must be of the same type as the current permission.
     * @return bool if the current permission is a subset of the specified permission; otherwise, .
     */
    public function IsSubsetOf($target) {}

    /**
     * Gets a value that indicates whether the type descriptor may be called from partially trusted code.
     * @return bool if the  property is set to ; otherwise, .
     */
    public function IsUnrestricted() {}

    /**
     * When overridden in a derived class, creates an XML encoding of the security object and its current state.
     * @return \System\Security\SecurityElement An XML encoding of the security object, including any state information.
     */
    public function ToXml() {}

    /**
     * When overridden in a derived class, creates a permission that is the union of the current permission and the specified permission.
     * @param \System\Security\IPermission $target A permission to combine with the current permission. It must be of the same type as the current permission.
     * @return \System\Security\IPermission A new permission that represents the union of the current permission and the specified permission.
     */
    public function Union($target) {}

}
