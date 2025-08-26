<?php
declare(strict_types=1);

namespace System\Security\AccessControl;

/**
 * Stub generated from .NET type System.Security.AccessControl.GenericAce
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents an Access Control Entry (ACE), and is the base class for all other ACE classes.
 */
abstract class GenericAce
{
    /**
     * @var \System\Security\AccessControl\AceType
     * Gets the type of this Access Control Entry (ACE).
     */
    public $AceType;

    /**
     * @var \System\Security\AccessControl\AceFlags
     * Gets or sets the  associated with this  object.
     */
    public $AceFlags;

    /**
     * @var bool
     * Gets a Boolean value that specifies whether this Access Control Entry (ACE) is inherited or is set explicitly.
     */
    public $IsInherited;

    /**
     * @var \System\Security\AccessControl\InheritanceFlags
     * Gets flags that specify the inheritance properties of this Access Control Entry (ACE).
     */
    public $InheritanceFlags;

    /**
     * @var \System\Security\AccessControl\PropagationFlags
     * Gets flags that specify the inheritance propagation properties of this Access Control Entry (ACE).
     */
    public $PropagationFlags;

    /**
     * @var \System\Security\AccessControl\AuditFlags
     * Gets the audit information associated with this Access Control Entry (ACE).
     */
    public $AuditFlags;

    /**
     * @var int
     * Gets the length, in bytes, of the binary representation of the current  object. This length should be used before marshaling the ACL into a binary array with the  method.
     */
    public $BinaryLength;

    /**
     * Creates a  object from the specified binary data.
     * @param array $binaryForm The binary data from which to create the new  object.
     * @param int $offset The offset at which to begin unmarshaling.
     * @return \System\Security\AccessControl\GenericAce The  object this method creates.
     */
    public static function CreateFromBinaryForm($binaryForm, $offset) {}

    /**
     * Marshals the contents of the  object into the specified byte array beginning at the specified offset.
     * @param array $binaryForm The byte array into which the contents of the  is marshaled.
     * @param int $offset The offset at which to start marshaling.
     * @return void
     */
    public function GetBinaryForm($binaryForm, $offset) {}

    /**
     * Creates a deep copy of this Access Control Entry (ACE).
     * @return \System\Security\AccessControl\GenericAce The  object that this method creates.
     */
    public function Copy() {}

    /**
     * Determines whether the specified  object is equal to the current  object.
     * @param \System\Object $o The  object to compare to the current  object.
     * @return bool if the specified  object is equal to the current  object; otherwise, .
     */
    public function Equals($o) {}

    /**
     * Serves as a hash function for the  class. The   method is suitable for use in hashing algorithms and data structures like a hash table.
     * @return int A hash code for the current  object.
     */
    public function GetHashCode() {}

}
