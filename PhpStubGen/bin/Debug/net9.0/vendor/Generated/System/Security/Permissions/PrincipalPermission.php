<?php
declare(strict_types=1);

namespace System\Security\Permissions;

/**
 * Stub generated from .NET type System.Security.Permissions.PrincipalPermission
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Allows checks against the active principal (see ) using the language constructs defined for both declarative and imperative security actions. This class cannot be inherited.
 */
class PrincipalPermission implements \System\Security\IPermission, \System\Security\Permissions\IUnrestrictedPermission
{
    /**
     * Returns a value indicating whether the current permission is unrestricted.
     * @return bool if the current permission is unrestricted; otherwise, .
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
     * @return \System\Security\IPermission A new permission that represents the intersection of the current permission and the specified permission. This new permission will be  if the intersection is empty.
     */
    public function Intersect($target) {}

    /**
     * Creates a permission that is the union of the current permission and the specified permission.
     * @param \System\Security\IPermission $other A permission to combine with the current permission. It must be of the same type as the current permission.
     * @return \System\Security\IPermission A new permission that represents the union of the current permission and the specified permission.
     */
    public function Union($other) {}

    /**
     * Determines whether the specified  object is equal to the current .
     * @param \System\Object $obj
     * @return bool if the specified  is equal to the current  object; otherwise, .
     */
    public function Equals($obj) {}

    /**
     * Gets a hash code for the  object that is suitable for use in hashing algorithms and data structures such as a hash table.
     * @return int A hash code for the current  object.
     */
    public function GetHashCode() {}

    /**
     * Creates and returns an identical copy of the current permission.
     * @return \System\Security\IPermission A copy of the current permission.
     */
    public function Copy() {}

    /**
     * Determines at run time whether the current principal matches the principal specified by the current permission.
     * @return void
     */
    public function Demand() {}

    /**
     * Creates an XML encoding of the permission and its current state.
     * @return \System\Security\SecurityElement An XML encoding of the permission, including any state information.
     */
    public function ToXml() {}

    /**
     * Reconstructs a permission with a specified state from an XML encoding.
     * @param \System\Security\SecurityElement $elem The XML encoding to use to reconstruct the permission.
     * @return void
     */
    public function FromXml($elem) {}

    /**
     * Creates and returns a string representing the current permission.
     * @return string A representation of the current permission.
     */
    public function ToString() {}

}
