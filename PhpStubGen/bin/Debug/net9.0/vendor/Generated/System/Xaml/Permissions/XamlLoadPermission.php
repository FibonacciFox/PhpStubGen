<?php
declare(strict_types=1);

namespace System\Xaml\Permissions;

/**
 * Stub generated from .NET type System.Xaml.Permissions.XamlLoadPermission
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Declares permissions for loading types from assemblies that are used by a XAML reader or writer.
 */
class XamlLoadPermission extends \System\Security\CodeAccessPermission implements \System\Security\Permissions\IUnrestrictedPermission
{
    /**
     * @param \System\Object $obj
     * @return bool
     */
    public function Equals($obj) {}

    /**
     * @return int
     */
    public function GetHashCode() {}

    /**
     * Creates and returns an identical copy of the current .
     * @return \System\Security\IPermission A copy of the current .
     */
    public function Copy() {}

    /**
     * Reconstructs a security object with a specified state from an XML encoding.
     * @param \System\Security\SecurityElement $elem The XML encoding to use to reconstruct the security object.
     * @return void
     */
    public function FromXml($elem) {}

    /**
     * Returns whether this  includes a specified  in its  list.
     * @param \System\Xaml\Permissions\XamlAccessLevel $requestedAccess The specific  to check for.
     * @return bool if  exists as an item in the  list of the current . Otherwise, .
     */
    public function Includes($requestedAccess) {}

    /**
     * Creates and returns a  that is the intersection of the current  and the specified permission.
     * @param \System\Security\IPermission $target A  to intersect with the current . Can be .
     * @return \System\Security\IPermission A new permission that represents the intersection of the current  and the specified . This new permission is  if the intersection is empty.
     */
    public function Intersect($target) {}

    /**
     * Determines whether the current  is a subset of the specified permission.
     * @param \System\Security\IPermission $target A permission that is to be tested for the subset relationship. Can be .
     * @return bool if the current  is a subset of the specified permission; otherwise, .
     */
    public function IsSubsetOf($target) {}

    /**
     * Creates an XML encoding of this  and its current state.
     * @return \System\Security\SecurityElement An XML encoding of this , including any state information.
     */
    public function ToXml() {}

    /**
     * Creates a permission that is the union of the current  and the specified permission.
     * @param \System\Security\IPermission $other A  to combine with the current . Can be .
     * @return \System\Security\IPermission A new  that represents the union of the current  and the specified .
     */
    public function Union($other) {}

    /**
     * Returns whether this  denotes unrestricted permissions.
     * @return bool if this  denotes unrestricted permissions.  if this  has specific access level restrictions in , or has no permissions.
     */
    public function IsUnrestricted() {}

}
