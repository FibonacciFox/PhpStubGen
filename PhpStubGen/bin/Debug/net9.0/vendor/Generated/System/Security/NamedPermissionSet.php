<?php
declare(strict_types=1);

namespace System\Security;

/**
 * Stub generated from .NET type System.Security.NamedPermissionSet
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines a permission set that has a name and description associated with it. This class cannot be inherited.
 */
class NamedPermissionSet extends \System\Security\PermissionSet
{
    /**
     * @var string
     * Gets or sets the text description of the current named permission set.
     */
    public $Description;

    /**
     * @var string
     * Gets or sets the name of the current named permission set.
     */
    public $Name;

    /**
     * @method \System\Security\NamedPermissionSet Copy(string $name)
     */
    /**
     * Creates a permission set copy from a named permission set.
     * @return \System\Security\PermissionSet A permission set that is a copy of the permissions in the named permission set.
     */
    public function Copy() {}

    /**
     * Determines whether the specified  object is equal to the current .
     * @param \System\Object $o The  object to compare with the current .
     * @return bool if the specified  is equal to the current  object; otherwise, .
     */
    public function Equals($o) {}

    /**
     * Reconstructs a named permission set with a specified state from an XML encoding.
     * @param \System\Security\SecurityElement $et A security element containing the XML representation of the named permission set.
     * @return void
     */
    public function FromXml($et) {}

    /**
     * Gets a hash code for the  object that is suitable for use in hashing algorithms and data structures such as a hash table.
     * @return int A hash code for the current  object.
     */
    public function GetHashCode() {}

    /**
     * Creates an XML element description of the named permission set.
     * @return \System\Security\SecurityElement The XML representation of the named permission set.
     */
    public function ToXml() {}

}
