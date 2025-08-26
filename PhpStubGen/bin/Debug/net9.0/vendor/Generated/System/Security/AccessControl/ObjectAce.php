<?php
declare(strict_types=1);

namespace System\Security\AccessControl;

/**
 * Stub generated from .NET type System.Security.AccessControl.ObjectAce
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Controls access to Directory Services objects. This class represents an Access Control Entry (ACE) associated with a directory object.
 */
class ObjectAce extends \System\Security\AccessControl\QualifiedAce
{
    /**
     * @var \System\Security\AccessControl\ObjectAceFlags
     * Gets or sets flags that specify whether the  and  properties contain values that identify valid object types.
     */
    public $ObjectAceFlags;

    /**
     * @var \System\Guid
     * Gets or sets the GUID of the object type associated with this  object.
     */
    public $ObjectAceType;

    /**
     * @var \System\Guid
     * Gets or sets the GUID of the object type that can inherit the Access Control Entry (ACE) that this  object represents.
     */
    public $InheritedObjectAceType;

    /**
     * @var int
     * Gets the length, in bytes, of the binary representation of the current  object. This length should be used before marshaling the ACL into a binary array with the  method.
     */
    public $BinaryLength;

    /**
     * Returns the maximum allowed length, in bytes, of an opaque data BLOB for callback Access Control Entries (ACEs).
     * @param bool $isCallback True if the  is a callback ACE type.
     * @return int The maximum allowed length, in bytes, of an opaque data BLOB for callback Access Control Entries (ACEs).
     */
    public static function MaxOpaqueLength($isCallback) {}

    /**
     * Marshals the contents of the  object into the specified byte array beginning at the specified offset.
     * @param array $binaryForm The byte array into which the contents of the  is marshaled.
     * @param int $offset The offset at which to start marshaling.
     * @return void
     */
    public function GetBinaryForm($binaryForm, $offset) {}

}
