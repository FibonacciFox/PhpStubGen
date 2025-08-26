<?php
declare(strict_types=1);

namespace System\Net\PeerToPeer;

/**
 * Stub generated from .NET type System.Net.PeerToPeer.PnrpPermission
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Specifies the values that are used in  object permissions.
 */
class PnrpPermission extends \System\Security\CodeAccessPermission implements \System\Security\Permissions\IUnrestrictedPermission
{
    /**
     * Creates and returns an identical copy of the current .
     * @return \System\Security\IPermission An object with an IPermission interface, whose instance contains a copy of the current instance of .
     */
    public function Copy() {}

    /**
     * Reconstructs a security object with a specified state from an XML encoding.
     * @param \System\Security\SecurityElement $e The XML encoding to use to reconstruct the permission.
     * @return void
     */
    public function FromXml($e) {}

    /**
     * Creates and returns a permission that is the intersection of the current  and the specified permission.
     * @param \System\Security\IPermission $target A permission to  with the current permission. It must be of the same type as the current permission.
     * @return \System\Security\IPermission A new permission that represents the intersection of the current  and the specified permission. This new permission is a  reference ( in Visual Basic) if the intersection is empty.
     */
    public function Intersect($target) {}

    /**
     * Determines whether the current  is a subset of the specified permission.
     * @param \System\Security\IPermission $target A permission that is to be tested for the subset relationship. This permission must be of the same type as the current permission.
     * @return bool if the current  is a subset of the specified permission; otherwise, .
     */
    public function IsSubsetOf($target) {}

    /**
     * Returns a value specifying whether the current  is unrestricted.
     * @return bool if the current permission is unrestricted; otherwise, .
     */
    public function IsUnrestricted() {}

    /**
     * Creates an XML encoding of the  and its current state.
     * @return \System\Security\SecurityElement A  object that contains an XML encoding of the permission, including any state information.
     */
    public function ToXml() {}

    /**
     * Creates a permission that is the union of the current  and the specified permission.
     * @param \System\Security\IPermission $target A permission to combine with the current permission. It must be of the same type as the current permission.
     * @return \System\Security\IPermission A new permission that represents the  of the current  and the specified permission.
     */
    public function Union($target) {}

}
