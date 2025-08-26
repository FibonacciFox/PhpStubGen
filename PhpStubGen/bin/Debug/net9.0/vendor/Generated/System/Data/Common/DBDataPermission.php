<?php
declare(strict_types=1);

namespace System\Data\Common;

/**
 * Stub generated from .NET type System.Data.Common.DBDataPermission
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Enables a .NET Framework data provider to help ensure that a user has a security level adequate for accessing data.
 */
abstract class DBDataPermission extends \System\Security\CodeAccessPermission implements \System\Security\Permissions\IUnrestrictedPermission
{
    /**
     * @var bool
     * Gets a value indicating whether a blank password is allowed.
     */
    public $AllowBlankPassword;

    /**
     * Adds access for the specified connection string to the existing state of the .
     * @param string $connectionString A permitted connection string.
     * @param string $restrictions String that identifies connection string parameters that are allowed or disallowed.
     * @param \System\Data\KeyRestrictionBehavior $behavior One of the  properties.
     * @return void
     */
    public function Add($connectionString, $restrictions, $behavior) {}

    /**
     * Creates and returns an identical copy of the current permission object.
     * @return \System\Security\IPermission A copy of the current permission object.
     */
    public function Copy() {}

    /**
     * Reconstructs a security object with a specified state from an XML encoding.
     * @param \System\Security\SecurityElement $elem
     * @return void
     */
    public function FromXml($elem) {}

    /**
     * Returns a new permission object representing the intersection of the current permission object and the specified permission object.
     * @param \System\Security\IPermission $target A permission object to intersect with the current permission object. It must be of the same type as the current permission object.
     * @return \System\Security\IPermission A new permission object that represents the intersection of the current permission object and the specified permission object. This new permission object is a null reference ( in Visual Basic) if the intersection is empty.
     */
    public function Intersect($target) {}

    /**
     * Returns a value indicating whether the current permission object is a subset of the specified permission object.
     * @param \System\Security\IPermission $target A permission object that is to be tested for the subset relationship. This object must be of the same type as the current permission object.
     * @return bool if the current permission object is a subset of the specified permission object, otherwise .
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
     * Returns a new permission object that is the union of the current and specified permission objects.
     * @param \System\Security\IPermission $other
     * @return \System\Security\IPermission A new permission object that represents the union of the current permission object and the specified permission object.
     */
    public function Union($other) {}

}
