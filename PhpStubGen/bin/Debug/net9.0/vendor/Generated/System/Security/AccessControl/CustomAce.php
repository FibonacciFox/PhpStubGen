<?php
declare(strict_types=1);

namespace System\Security\AccessControl;

/**
 * Stub generated from .NET type System.Security.AccessControl.CustomAce
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents an Access Control Entry (ACE) that is not defined by one of the members of the  enumeration.
 */
class CustomAce extends \System\Security\AccessControl\GenericAce
{
    /**
     * @var int
     * Gets the length of the opaque data associated with this  object.
     */
    public $OpaqueLength;

    /**
     * @var int
     * Gets the length, in bytes, of the binary representation of the current  object. This length should be used before marshaling the ACL into a binary array with the  method.
     */
    public $BinaryLength;

    /**
     * Returns the opaque data associated with this  object.
     * @return array An array of byte values that represents the opaque data associated with this  object.
     */
    public function GetOpaque() {}

    /**
     * Sets the opaque callback data associated with this  object.
     * @param array $opaque An array of byte values that represents the opaque callback data for this  object.
     * @return void
     */
    public function SetOpaque($opaque) {}

    /**
     * Marshals the contents of the  object into the specified byte array beginning at the specified offset.
     * @param array $binaryForm The byte array into which the contents of the  is marshaled.
     * @param int $offset The offset at which to start marshaling.
     * @return void
     */
    public function GetBinaryForm($binaryForm, $offset) {}

}
