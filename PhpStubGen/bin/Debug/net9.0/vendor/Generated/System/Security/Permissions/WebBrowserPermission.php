<?php
declare(strict_types=1);

namespace System\Security\Permissions;

/**
 * Stub generated from .NET type System.Security.Permissions.WebBrowserPermission
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The  object controls the ability to create the WebBrowser control.
 */
class WebBrowserPermission extends \System\Security\CodeAccessPermission implements \System\Security\Permissions\IUnrestrictedPermission
{
    /**
     * @var \System\Security\Permissions\WebBrowserPermissionLevel
     * Gets or sets the current value of the Web browser permission level.
     */
    public $Level;

    /**
     * Returns a value indicating whether the current permission is unrestricted.
     * @return bool if the  property is set to ; otherwise, .
     */
    public function IsUnrestricted() {}

    /**
     * Determines whether the current permission is a subset of the specified permission.
     * @param \System\Security\IPermission $target A permission that is to be tested for the subset relationship. This permission must be of the same type as the current permission.
     * @return bool if the current permission is a subset of the specified permission; otherwise, .
     */
    public function IsSubsetOf($target) {}

    /**
     * Creates and returns a permission that is the intersection of the current permission and the specified permission.
     * @param \System\Security\IPermission $target A permission to intersect with the current permission. It must be of the same type as the current permission.
     * @return \System\Security\IPermission The intersection of two permissions is a permission that describes the state that they both describe in common. Only a demand that passes both original permissions will be valid for the intersected permission.
     */
    public function Intersect($target) {}

    /**
     * Creates a permission that is the union of the current permission and the specified permission.
     * @param \System\Security\IPermission $target A permission to combine with the current permission. It must be of the same type as the current permission.
     * @return \System\Security\IPermission A new permission that represents the union of the current permission and the specified permission.
     */
    public function Union($target) {}

    /**
     * Creates and returns an identical copy of the current permission.
     * @return \System\Security\IPermission A copy of the current permission.
     */
    public function Copy() {}

    /**
     * Creates an XML encoding of the permission and its current state.
     * @return \System\Security\SecurityElement An XML encoding of the permission, including any state information.
     */
    public function ToXml() {}

    /**
     * Reconstructs a permission with a specified state from an XML encoding.
     * @param \System\Security\SecurityElement $securityElement The XML encoding to use to reconstruct the permission.
     * @return void
     */
    public function FromXml($securityElement) {}

}
