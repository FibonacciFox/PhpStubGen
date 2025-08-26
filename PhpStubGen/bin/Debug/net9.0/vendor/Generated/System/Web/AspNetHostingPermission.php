<?php
declare(strict_types=1);

namespace System\Web;

/**
 * Stub generated from .NET type System.Web.AspNetHostingPermission
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Controls access permissions in ASP.NET hosted environments. This class cannot be inherited.
 */
class AspNetHostingPermission extends \System\Security\CodeAccessPermission implements \System\Security\Permissions\IUnrestrictedPermission
{
    /**
     * @var \System\Web\AspNetHostingPermissionLevel
     * Gets or sets the current hosting permission level for an ASP.NET application.
     */
    public $Level;

    /**
     * Returns a value indicating whether unrestricted access to the resource that is protected by the current permission is allowed.
     * @return bool if unrestricted use of the resource protected by the permission is allowed; otherwise, .
     */
    public function IsUnrestricted() {}

    /**
     * When implemented by a derived class, creates and returns an identical copy of the current permission object.
     * @return \System\Security\IPermission A copy of the current permission object.
     */
    public function Copy() {}

    /**
     * Creates a permission that is the union of the current permission and the specified permission.
     * @param \System\Security\IPermission $target A permission to combine with the current permission. It must be of the same type as the current permission.
     * @return \System\Security\IPermission An  that represents the union of the current permission and the specified permission.
     */
    public function Union($target) {}

    /**
     * When implemented by a derived class, creates and returns a permission that is the intersection of the current permission and the specified permission.
     * @param \System\Security\IPermission $target A permission to combine with the current permission. It must be of the same type as the current permission.
     * @return \System\Security\IPermission An  that represents the intersection of the current permission and the specified permission; otherwise,  if the intersection is empty.
     */
    public function Intersect($target) {}

    /**
     * Returns a value indicating whether the current permission is a subset of the specified permission.
     * @param \System\Security\IPermission $target The  to combine with the current permission. It must be of the same type as the current .
     * @return bool if the current  is a subset of the specified ; otherwise, .
     */
    public function IsSubsetOf($target) {}

    /**
     * Reconstructs a permission object with a specified state from an XML encoding.
     * @param \System\Security\SecurityElement $securityElement The  containing the XML encoding to use to reconstruct the permission object.
     * @return void
     */
    public function FromXml($securityElement) {}

    /**
     * Creates an XML encoding of the permission object and its current state.
     * @return \System\Security\SecurityElement A  containing the XML encoding of the permission object, including any state information.
     */
    public function ToXml() {}

}
