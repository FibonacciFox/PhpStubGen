<?php
declare(strict_types=1);

namespace System\Security\AccessControl;

/**
 * Stub generated from .NET type System.Security.AccessControl.CommonAcl
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents an access control list (ACL) and is the base class for the  and  classes.
 */
abstract class CommonAcl extends \System\Security\AccessControl\GenericAcl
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
     * Gets the length, in bytes, of the binary representation of the current  object. This length should be used before marshaling the access control list (ACL) into a binary array by using the  method.
     */
    public $BinaryLength;

    /**
     * @var bool
     * Gets a Boolean value that specifies whether the access control entries (ACEs) in the current  object are in canonical order.
     */
    public $IsCanonical;

    /**
     * @var bool
     * Sets whether the  object is a container.
     */
    public $IsContainer;

    /**
     * @var bool
     * Sets whether the current  object is a directory object access control list (ACL).
     */
    public $IsDS;

    /**
     * Marshals the contents of the  object into the specified byte array beginning at the specified offset.
     * @param array $binaryForm The byte array into which the contents of the  is marshaled.
     * @param int $offset The offset at which to start marshaling.
     * @return void
     */
    public function GetBinaryForm($binaryForm, $offset) {}

    /**
     * Removes all inherited access control entries (ACEs) from this  object.
     * @return void
     */
    public function RemoveInheritedAces() {}

    /**
     * Removes all access control entries (ACEs) contained by this  object that are associated with the specified  object.
     * @param \System\Security\Principal\SecurityIdentifier $sid The  object to check for.
     * @return void
     */
    public function Purge($sid) {}

}
