<?php
declare(strict_types=1);

namespace System\Security\AccessControl;

/**
 * Stub generated from .NET type System.Security.AccessControl.CommonAce
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents an access control entry (ACE).
 */
class CommonAce extends \System\Security\AccessControl\QualifiedAce
{
    /**
     * @var int
     * Gets the length, in bytes, of the binary representation of the current  object. Use this length with the  method before marshaling the ACL into a binary array.
     */
    public $BinaryLength;

    /**
     * Gets the maximum allowed length of an opaque data BLOB for callback access control entries (ACEs).
     * @param bool $isCallback to specify that the  object is a callback ACE type.
     * @return int The allowed length of an opaque data BLOB.
     */
    public static function MaxOpaqueLength($isCallback) {}

    /**
     * Marshals the contents of the  object into the specified byte array beginning at the specified offset.
     * @param array $binaryForm The byte array into which the contents of the  object is marshaled.
     * @param int $offset The offset at which to start marshaling.
     * @return void
     */
    public function GetBinaryForm($binaryForm, $offset) {}

}
