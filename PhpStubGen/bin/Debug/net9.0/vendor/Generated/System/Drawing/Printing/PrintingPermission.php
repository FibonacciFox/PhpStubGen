<?php
declare(strict_types=1);

namespace System\Drawing\Printing;

/**
 * Stub generated from .NET type System.Drawing.Printing.PrintingPermission
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Controls access to printers. This class cannot be inherited.
 */
class PrintingPermission extends \System\Security\CodeAccessPermission implements \System\Security\Permissions\IUnrestrictedPermission
{
    /**
     * @var \System\Drawing\Printing\PrintingPermissionLevel
     * Gets or sets the code's level of printing access.
     */
    public $Level;

    /**
     * Creates and returns an identical copy of the current permission object.
     * @return \System\Security\IPermission A copy of the current permission object.
     */
    public function Copy() {}

    /**
     * Reconstructs a security object with a specified state from an XML encoding.
     * @param \System\Security\SecurityElement $element The XML encoding to use to reconstruct the security object.
     * @return void
     */
    public function FromXml($element) {}

    /**
     * Creates and returns a permission that is the intersection of the current permission object and a target permission object.
     * @param \System\Security\IPermission $target A permission object of the same type as the current permission object.
     * @return \System\Security\IPermission A new permission object that represents the intersection of the current object and the specified target. This object is  if the intersection is empty.
     */
    public function Intersect($target) {}

    /**
     * Determines whether the current permission object is a subset of the specified permission.
     * @param \System\Security\IPermission $target A permission object that is to be tested for the subset relationship. This object must be of the same type as the current permission object.
     * @return bool if the current permission object is a subset of ; otherwise, .
     */
    public function IsSubsetOf($target) {}

    /**
     * Gets a value indicating whether the permission is unrestricted.
     * @return bool if permission is unrestricted; otherwise, .
     */
    public function IsUnrestricted() {}

    /**
     * Creates an XML encoding of the security object and its current state.
     * @return \System\Security\SecurityElement An XML encoding of the security object, including any state information.
     */
    public function ToXml() {}

    /**
     * Creates a permission that combines the permission object and the target permission object.
     * @param \System\Security\IPermission $target A permission object of the same type as the current permission object.
     * @return \System\Security\IPermission A new permission object that represents the union of the current permission object and the specified permission object.
     */
    public function Union($target) {}

}
