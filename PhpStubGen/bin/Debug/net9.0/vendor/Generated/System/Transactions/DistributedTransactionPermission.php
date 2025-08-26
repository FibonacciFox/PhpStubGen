<?php
declare(strict_types=1);

namespace System\Transactions;

/**
 * Stub generated from .NET type System.Transactions.DistributedTransactionPermission
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The permission that is demanded by  when management of a transaction is escalated to MSDTC. This class cannot be inherited.
 */
class DistributedTransactionPermission extends \System\Security\CodeAccessPermission implements \System\Security\Permissions\IUnrestrictedPermission
{
    /**
     * Creates and returns an identical copy of the current permission.
     * @return \System\Security\IPermission A copy of the current permission.
     */
    public function Copy() {}

    /**
     * Reconstructs a permission with a specified state from an XML encoding.
     * @param \System\Security\SecurityElement $securityElement The XML encoding used to reconstruct the permission.
     * @return void
     */
    public function FromXml($securityElement) {}

    /**
     * Creates and returns a permission that is the intersection of the current permission and the specified permission.
     * @param \System\Security\IPermission $target A permission to intersect with the current permission. It must be the same type as the current permission.
     * @return \System\Security\IPermission A new permission that represents the intersection of the current permission and the specified permission. This new permission is  if the intersection is empty.
     */
    public function Intersect($target) {}

    /**
     * Returns a value that indicates whether the current permission is a subset of the specified permission.
     * @param \System\Security\IPermission $target A permission to test for the subset relationship. This permission must be the same type as the current permission.
     * @return bool if the current  is a subset of the specified ; otherwise, .
     */
    public function IsSubsetOf($target) {}

    /**
     * Returns a value that indicates whether unrestricted access to the resource that is protected by the current permission is allowed.
     * @return bool if unrestricted use of the resource protected by the permission is allowed; otherwise, .
     */
    public function IsUnrestricted() {}

    /**
     * Creates an XML encoding of the security object and its current state.
     * @return \System\Security\SecurityElement A  that contains the XML encoding of the security object, including any state information.
     */
    public function ToXml() {}

    /**
     * Creates a permission that is the union of the current permission and the specified permission.
     * @param \System\Security\IPermission $target A permission to combine with the current permission. It must be of the same type as the current permission.
     * @return \System\Security\IPermission An  that represents the union of the current permission and the specified permission.
     */
    public function Union($target) {}

}
