<?php
declare(strict_types=1);

namespace System\Security\AccessControl;

/**
 * Stub generated from .NET type System.Security.AccessControl.RawAcl
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents an Access Control List (ACL).
 */
class RawAcl extends \System\Security\AccessControl\GenericAcl
{
    /**
     * @var int
     * Gets the revision level of the .
     */
    public $Revision;

    /**
     * @var int
     * Gets the number of access control entries (ACEs) in the current  object.
     */
    public $Count;

    /**
     * @var int
     * Gets the length, in bytes, of the binary representation of the current  object. This length should be used before marshaling the ACL into a binary array with the  method.
     */
    public $BinaryLength;

    /**
     * Marshals the contents of the  object into the specified byte array beginning at the specified offset.
     * @param array $binaryForm The byte array into which the contents of the  is marshaled.
     * @param int $offset The offset at which to start marshaling.
     * @return void
     */
    public function GetBinaryForm($binaryForm, $offset) {}

    /**
     * Inserts the specified Access Control Entry (ACE) at the specified index.
     * @param int $index The position at which to add the new ACE. Specify the value of the  property to insert an ACE at the end of the  object.
     * @param \System\Security\AccessControl\GenericAce $ace The ACE to insert.
     * @return void
     */
    public function InsertAce($index, $ace) {}

    /**
     * Removes the Access Control Entry (ACE) at the specified location.
     * @param int $index The zero-based index of the ACE to remove.
     * @return void
     */
    public function RemoveAce($index) {}

}
