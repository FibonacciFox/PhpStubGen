<?php
declare(strict_types=1);

namespace System\Security\AccessControl;

/**
 * Stub generated from .NET type System.Security.AccessControl.DiscretionaryAcl
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a Discretionary Access Control List (DACL).
 */
class DiscretionaryAcl extends \System\Security\AccessControl\CommonAcl
{
    /**
     * @method void AddAccess(\System\Security\AccessControl\AccessControlType $accessType, \System\Security\Principal\SecurityIdentifier $sid, int $accessMask, \System\Security\AccessControl\InheritanceFlags $inheritanceFlags, \System\Security\AccessControl\PropagationFlags $propagationFlags)
     * @method void AddAccess(\System\Security\AccessControl\AccessControlType $accessType, \System\Security\Principal\SecurityIdentifier $sid, int $accessMask, \System\Security\AccessControl\InheritanceFlags $inheritanceFlags, \System\Security\AccessControl\PropagationFlags $propagationFlags, \System\Security\AccessControl\ObjectAceFlags $objectFlags, \System\Guid $objectType, \System\Guid $inheritedObjectType)
     * @method void SetAccess(\System\Security\AccessControl\AccessControlType $accessType, \System\Security\Principal\SecurityIdentifier $sid, int $accessMask, \System\Security\AccessControl\InheritanceFlags $inheritanceFlags, \System\Security\AccessControl\PropagationFlags $propagationFlags)
     * @method void SetAccess(\System\Security\AccessControl\AccessControlType $accessType, \System\Security\Principal\SecurityIdentifier $sid, int $accessMask, \System\Security\AccessControl\InheritanceFlags $inheritanceFlags, \System\Security\AccessControl\PropagationFlags $propagationFlags, \System\Security\AccessControl\ObjectAceFlags $objectFlags, \System\Guid $objectType, \System\Guid $inheritedObjectType)
     * @method bool RemoveAccess(\System\Security\AccessControl\AccessControlType $accessType, \System\Security\Principal\SecurityIdentifier $sid, int $accessMask, \System\Security\AccessControl\InheritanceFlags $inheritanceFlags, \System\Security\AccessControl\PropagationFlags $propagationFlags)
     * @method bool RemoveAccess(\System\Security\AccessControl\AccessControlType $accessType, \System\Security\Principal\SecurityIdentifier $sid, int $accessMask, \System\Security\AccessControl\InheritanceFlags $inheritanceFlags, \System\Security\AccessControl\PropagationFlags $propagationFlags, \System\Security\AccessControl\ObjectAceFlags $objectFlags, \System\Guid $objectType, \System\Guid $inheritedObjectType)
     * @method void RemoveAccessSpecific(\System\Security\AccessControl\AccessControlType $accessType, \System\Security\Principal\SecurityIdentifier $sid, int $accessMask, \System\Security\AccessControl\InheritanceFlags $inheritanceFlags, \System\Security\AccessControl\PropagationFlags $propagationFlags)
     * @method void RemoveAccessSpecific(\System\Security\AccessControl\AccessControlType $accessType, \System\Security\Principal\SecurityIdentifier $sid, int $accessMask, \System\Security\AccessControl\InheritanceFlags $inheritanceFlags, \System\Security\AccessControl\PropagationFlags $propagationFlags, \System\Security\AccessControl\ObjectAceFlags $objectFlags, \System\Guid $objectType, \System\Guid $inheritedObjectType)
     */
    /**
     * Adds an Access Control Entry (ACE) with the specified settings to the current  object.
     * @param \System\Security\AccessControl\AccessControlType $accessType The type of access control (allow or deny) to add.
     * @param \System\Security\Principal\SecurityIdentifier $sid The  for which to add an ACE.
     * @param \System\Security\AccessControl\ObjectAccessRule $rule The  for the new access.
     * @return void
     */
    public function AddAccess($accessType, $sid, $rule) {}

    /**
     * Sets the specified access control for the specified  object.
     * @param \System\Security\AccessControl\AccessControlType $accessType The type of access control (allow or deny) to set.
     * @param \System\Security\Principal\SecurityIdentifier $sid The  for which to set an ACE.
     * @param \System\Security\AccessControl\ObjectAccessRule $rule The  for which to set access.
     * @return void
     */
    public function SetAccess($accessType, $sid, $rule) {}

    /**
     * Removes the specified access control rule from the current  object.
     * @param \System\Security\AccessControl\AccessControlType $accessType The type of access control (allow or deny) to remove.
     * @param \System\Security\Principal\SecurityIdentifier $sid The  for which to remove an access control rule.
     * @param \System\Security\AccessControl\ObjectAccessRule $rule The  for which to remove access.
     * @return bool Returns .
     */
    public function RemoveAccess($accessType, $sid, $rule) {}

    /**
     * Removes the specified Access Control Entry (ACE) from the current  object.
     * @param \System\Security\AccessControl\AccessControlType $accessType The type of access control (allow or deny) to remove.
     * @param \System\Security\Principal\SecurityIdentifier $sid The  for which to remove an ACE.
     * @param \System\Security\AccessControl\ObjectAccessRule $rule The  for which to remove access.
     * @return void
     */
    public function RemoveAccessSpecific($accessType, $sid, $rule) {}

}
