<?php
declare(strict_types=1);

namespace System\Security\AccessControl;

/**
 * Stub generated from .NET type System.Security.AccessControl.GenericAcl
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents an access control list (ACL) and is the base class for the , , , and  classes.
 */
abstract class GenericAcl implements \System\Collections\ICollection
{
    /**
     * @var int
     * Gets the revision level of the .
     */
    public $Revision;

    /**
     * @var int
     * Gets the length, in bytes, of the binary representation of the current  object. This length should be used before marshaling the ACL into a binary array with the  method.
     */
    public $BinaryLength;

    /**
     * @var int
     * Gets the number of access control entries (ACEs) in the current  object.
     */
    public $Count;

    /**
     * @var bool
     * This property is always set to . It is implemented only because it is required for the implementation of the  interface.
     */
    public $IsSynchronized;

    /**
     * @var \System\Object
     * This property always returns . It is implemented only because it is required for the implementation of the  interface.
     */
    public $SyncRoot;

    /**
     * Marshals the contents of the  object into the specified byte array beginning at the specified offset.
     * @param array $binaryForm The byte array into which the contents of the  is marshaled.
     * @param int $offset The offset at which to start marshaling.
     * @return void
     */
    public function GetBinaryForm($binaryForm, $offset) {}

    /**
     * Copies each  of the current  into the specified array.
     * @param array $array The array into which copies of the  objects contained by the current  are placed.
     * @param int $index The zero-based index of  where the copying begins.
     * @return void
     */
    public function CopyTo($array, $index) {}

    /**
     * Retrieves an object that you can use to iterate through the access control entries (ACEs) in an access control list (ACL).
     * @return \System\Security\AccessControl\AceEnumerator An enumerator object.
     */
    public function GetEnumerator() {}

    /**
     * @return int
     */
    public function get_Count() {}

    /**
     * @return \System\Object
     */
    public function get_SyncRoot() {}

    /**
     * @return bool
     */
    public function get_IsSynchronized() {}

}
