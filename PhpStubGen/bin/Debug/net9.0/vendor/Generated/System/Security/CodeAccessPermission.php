<?php
declare(strict_types=1);

namespace System\Security;

/**
 * Stub generated from .NET type System.Security.CodeAccessPermission
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines the underlying structure of all code access permissions.
 */
abstract class CodeAccessPermission implements \System\Security\IPermission, \System\Security\IStackWalk
{
    /**
     * Declares that the calling code can access the resource protected by a permission demand through the code that calls this method, even if callers higher in the stack have not been granted permission to access the resource. Using  can create security issues.
     * @return void
     */
    public function Assert() {}

    /**
     * When implemented by a derived class, creates and returns an identical copy of the current permission object.
     * @return \System\Security\IPermission A copy of the current permission object.
     */
    public function Copy() {}

    /**
     * Forces a  at run time if all callers higher in the call stack have not been granted the permission specified by the current instance.
     * @return void
     */
    public function Demand() {}

    /**
     * Prevents callers higher in the call stack from using the code that calls this method to access the resource specified by the current instance.
     * @return void
     */
    public function Deny() {}

    /**
     * Determines whether the specified  object is equal to the current .
     * @param \System\Object $obj The  object to compare with the current .
     * @return bool if the specified  object is equal to the current ; otherwise, .
     */
    public function Equals($obj) {}

    /**
     * When overridden in a derived class, reconstructs a security object with a specified state from an XML encoding.
     * @param \System\Security\SecurityElement $elem The XML encoding to use to reconstruct the security object.
     * @return void
     */
    public function FromXml($elem) {}

    /**
     * Gets a hash code for the  object that is suitable for use in hashing algorithms and data structures such as a hash table.
     * @return int A hash code for the current  object.
     */
    public function GetHashCode() {}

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
     * Prevents callers higher in the call stack from using the code that calls this method to access all resources except for the resource specified by the current instance.
     * @return void
     */
    public function PermitOnly() {}

    /**
     * Causes all previous overrides for the current frame to be removed and no longer in effect.
     * @return void
     */
    public static function RevertAll() {}

    /**
     * Causes any previous  for the current frame to be removed and no longer in effect.
     * @return void
     */
    public static function RevertAssert() {}

    /**
     * Causes any previous  for the current frame to be removed and no longer in effect.
     * @return void
     */
    public static function RevertDeny() {}

    /**
     * Causes any previous  for the current frame to be removed and no longer in effect.
     * @return void
     */
    public static function RevertPermitOnly() {}

    /**
     * Creates and returns a string representation of the current permission object.
     * @return string A string representation of the current permission object.
     */
    public function ToString() {}

    /**
     * When overridden in a derived class, creates an XML encoding of the security object and its current state.
     * @return \System\Security\SecurityElement An XML encoding of the security object, including any state information.
     */
    public function ToXml() {}

    /**
     * When overridden in a derived class, creates a permission that is the union of the current permission and the specified permission.
     * @param \System\Security\IPermission $other A permission to combine with the current permission. It must be of the same type as the current permission.
     * @return \System\Security\IPermission A new permission that represents the union of the current permission and the specified permission.
     */
    public function Union($other) {}

}
