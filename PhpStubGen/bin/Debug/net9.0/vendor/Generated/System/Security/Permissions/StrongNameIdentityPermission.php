<?php
declare(strict_types=1);

namespace System\Security\Permissions;

/**
 * Stub generated from .NET type System.Security.Permissions.StrongNameIdentityPermission
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines the identity permission for strong names. This class cannot be inherited.
 */
class StrongNameIdentityPermission extends \System\Security\CodeAccessPermission
{
    /**
     * @var string
     * Gets or sets the simple name portion of the strong name identity.
     */
    public $Name;

    /**
     * @var \System\Security\Permissions\StrongNamePublicKeyBlob
     * Gets or sets the public key blob that defines the strong name identity namespace.
     */
    public $PublicKey;

    /**
     * @var \System\Version
     * Gets or sets the version number of the identity.
     */
    public $Version;

    /**
     * Creates and returns an identical copy of the current permission.
     * @return \System\Security\IPermission A copy of the current permission.
     */
    public function Copy() {}

    /**
     * Reconstructs a permission with a specified state from an XML encoding.
     * @param \System\Security\SecurityElement $e The XML encoding to use to reconstruct the permission.
     * @return void
     */
    public function FromXml($e) {}

    /**
     * Creates and returns a permission that is the intersection of the current permission and the specified permission.
     * @param \System\Security\IPermission $target A permission to intersect with the current permission. It must be of the same type as the current permission.
     * @return \System\Security\IPermission A new permission that represents the intersection of the current permission and the specified permission, or  if the intersection is empty.
     */
    public function Intersect($target) {}

    /**
     * Determines whether the current permission is a subset of the specified permission.
     * @param \System\Security\IPermission $target A permission that is to be tested for the subset relationship. This permission must be of the same type as the current permission.
     * @return bool if the current permission is a subset of the specified permission; otherwise, .
     */
    public function IsSubsetOf($target) {}

    /**
     * Creates an XML encoding of the permission and its current state.
     * @return \System\Security\SecurityElement An XML encoding of the permission, including any state information.
     */
    public function ToXml() {}

    /**
     * Creates a permission that is the union of the current permission and the specified permission.
     * @param \System\Security\IPermission $target A permission to combine with the current permission. It must be of the same type as the current permission.
     * @return \System\Security\IPermission A new permission that represents the union of the current permission and the specified permission.
     */
    public function Union($target) {}

}
