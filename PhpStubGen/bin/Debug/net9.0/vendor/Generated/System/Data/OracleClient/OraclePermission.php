<?php
declare(strict_types=1);

namespace System\Data\OracleClient;

/**
 * Stub generated from .NET type System.Data.OracleClient.OraclePermission
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Enables the .NET Framework Data Provider for Oracle to help ensure that a user has a security level adequate to access an Oracle database.
 */
class OraclePermission extends \System\Security\CodeAccessPermission implements \System\Security\Permissions\IUnrestrictedPermission
{
    /**
     * @var bool
     * Gets a value indicating whether a blank password is allowed.
     */
    public $AllowBlankPassword;

    /**
     * Creates a new set of permissions.
     * @param string $connectionString The connection string.
     * @param string $restrictions The key restrictions.
     * @param \System\Data\KeyRestrictionBehavior $behavior One of the  enumerations.
     * @return void
     */
    public function Add($connectionString, $restrictions, $behavior) {}

    /**
     * When implemented by a derived class, creates and returns an identical copy of the current permission object.
     * @return \System\Security\IPermission A copy of the current permission object.
     */
    public function Copy() {}

    /**
     * When overridden in a derived class, reconstructs a security object with a specified state from an XML encoding.
     * @param \System\Security\SecurityElement $securityElement A  expression.
     * @return void
     */
    public function FromXml($securityElement) {}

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
     * Returns a value indicating whether the permission can be represented as unrestricted without any knowledge of the permission semantics.
     * @return bool if the permission can be represented as unrestricted.
     */
    public function IsUnrestricted() {}

    /**
     * Creates an XML encoding of the security object and its current state.
     * @return \System\Security\SecurityElement An XML encoding of the security object, including any state information.
     */
    public function ToXml() {}

    /**
     * Creates a permission that is the union of the current permission and the specified permission.
     * @param \System\Security\IPermission $target A permission to combine with the current permission. It must be of the same type as the current permission.
     * @return \System\Security\IPermission A new permission that represents the union of the current permission and the specified permission.
     */
    public function Union($target) {}

}
