<?php
declare(strict_types=1);

namespace System\Net\NetworkInformation;

/**
 * Stub generated from .NET type System.Net.NetworkInformation.NetworkInformationPermission
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Controls access to network information and traffic statistics for the local computer. This class cannot be inherited.
 */
class NetworkInformationPermission extends \System\Security\CodeAccessPermission implements \System\Security\Permissions\IUnrestrictedPermission
{
    /**
     * @var \System\Net\NetworkInformation\NetworkInformationAccess
     * Gets the level of access to network information controlled by this permission.
     */
    public $Access;

    /**
     * Adds the specified value to this permission.
     * @param \System\Net\NetworkInformation\NetworkInformationAccess $access One of the  values.
     * @return void
     */
    public function AddPermission($access) {}

    /**
     * Returns a value indicating whether the current permission is unrestricted.
     * @return bool if the current permission is unrestricted; otherwise, .
     */
    public function IsUnrestricted() {}

    /**
     * Creates and returns an identical copy of this permission.
     * @return \System\Security\IPermission A  that is identical to the current permission
     */
    public function Copy() {}

    /**
     * Creates a permission that is the union of this permission and the specified permission.
     * @param \System\Security\IPermission $target A  permission to combine with the current permission.
     * @return \System\Security\IPermission A new permission that represents the union of the current permission and the specified permission.
     */
    public function Union($target) {}

    /**
     * Creates and returns a permission that is the intersection of the current permission and the specified permission.
     * @param \System\Security\IPermission $target An  to intersect with the current permission. It must be of the same type as the current permission.
     * @return \System\Security\IPermission A  that represents the intersection of the current permission and the specified permission. This new permission is  if the intersection is empty or  is .
     */
    public function Intersect($target) {}

    /**
     * Determines whether the current permission is a subset of the specified permission.
     * @param \System\Security\IPermission $target An  that is to be tested for the subset relationship. This permission must be of the same type as the current permission
     * @return bool if the current permission is a subset of the specified permission; otherwise, .
     */
    public function IsSubsetOf($target) {}

    /**
     * Sets the state of this permission using the specified XML encoding.
     * @param \System\Security\SecurityElement $securityElement A  that contains the XML encoding to use to set the state of the current permission
     * @return void
     */
    public function FromXml($securityElement) {}

    /**
     * Creates an XML encoding of the state of this permission.
     * @return \System\Security\SecurityElement A  that contains the XML encoding of the current permission.
     */
    public function ToXml() {}

}
