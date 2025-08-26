<?php
declare(strict_types=1);

namespace System\Security\AccessControl;

/**
 * Stub generated from .NET type System.Security.AccessControl.SystemAcl
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a System Access Control List (SACL).
 */
class SystemAcl extends \System\Security\AccessControl\CommonAcl
{
    /**
     * @method void AddAudit(\System\Security\AccessControl\AuditFlags $auditFlags, \System\Security\Principal\SecurityIdentifier $sid, int $accessMask, \System\Security\AccessControl\InheritanceFlags $inheritanceFlags, \System\Security\AccessControl\PropagationFlags $propagationFlags)
     * @method void AddAudit(\System\Security\AccessControl\AuditFlags $auditFlags, \System\Security\Principal\SecurityIdentifier $sid, int $accessMask, \System\Security\AccessControl\InheritanceFlags $inheritanceFlags, \System\Security\AccessControl\PropagationFlags $propagationFlags, \System\Security\AccessControl\ObjectAceFlags $objectFlags, \System\Guid $objectType, \System\Guid $inheritedObjectType)
     * @method void SetAudit(\System\Security\AccessControl\AuditFlags $auditFlags, \System\Security\Principal\SecurityIdentifier $sid, int $accessMask, \System\Security\AccessControl\InheritanceFlags $inheritanceFlags, \System\Security\AccessControl\PropagationFlags $propagationFlags)
     * @method void SetAudit(\System\Security\AccessControl\AuditFlags $auditFlags, \System\Security\Principal\SecurityIdentifier $sid, int $accessMask, \System\Security\AccessControl\InheritanceFlags $inheritanceFlags, \System\Security\AccessControl\PropagationFlags $propagationFlags, \System\Security\AccessControl\ObjectAceFlags $objectFlags, \System\Guid $objectType, \System\Guid $inheritedObjectType)
     * @method bool RemoveAudit(\System\Security\AccessControl\AuditFlags $auditFlags, \System\Security\Principal\SecurityIdentifier $sid, int $accessMask, \System\Security\AccessControl\InheritanceFlags $inheritanceFlags, \System\Security\AccessControl\PropagationFlags $propagationFlags)
     * @method bool RemoveAudit(\System\Security\AccessControl\AuditFlags $auditFlags, \System\Security\Principal\SecurityIdentifier $sid, int $accessMask, \System\Security\AccessControl\InheritanceFlags $inheritanceFlags, \System\Security\AccessControl\PropagationFlags $propagationFlags, \System\Security\AccessControl\ObjectAceFlags $objectFlags, \System\Guid $objectType, \System\Guid $inheritedObjectType)
     * @method void RemoveAuditSpecific(\System\Security\AccessControl\AuditFlags $auditFlags, \System\Security\Principal\SecurityIdentifier $sid, int $accessMask, \System\Security\AccessControl\InheritanceFlags $inheritanceFlags, \System\Security\AccessControl\PropagationFlags $propagationFlags)
     * @method void RemoveAuditSpecific(\System\Security\AccessControl\AuditFlags $auditFlags, \System\Security\Principal\SecurityIdentifier $sid, int $accessMask, \System\Security\AccessControl\InheritanceFlags $inheritanceFlags, \System\Security\AccessControl\PropagationFlags $propagationFlags, \System\Security\AccessControl\ObjectAceFlags $objectFlags, \System\Guid $objectType, \System\Guid $inheritedObjectType)
     */
    /**
     * Adds an audit rule to the current  object.
     * @param \System\Security\Principal\SecurityIdentifier $sid The  for which to add an audit rule.
     * @param \System\Security\AccessControl\ObjectAuditRule $rule The  for the new audit rule.
     * @return void
     */
    public function AddAudit($sid, $rule) {}

    /**
     * Sets the specified audit rule for the specified  object.
     * @param \System\Security\Principal\SecurityIdentifier $sid The  for which to set an audit rule.
     * @param \System\Security\AccessControl\ObjectAuditRule $rule The  for which to set an audit rule.
     * @return void
     */
    public function SetAudit($sid, $rule) {}

    /**
     * Removes the specified audit rule from the current  object.
     * @param \System\Security\Principal\SecurityIdentifier $sid The  for which to remove an audit rule.
     * @param \System\Security\AccessControl\ObjectAuditRule $rule The  for which to remove an audit rule.
     * @return bool if this method successfully removes the specified audit rule; otherwise, .
     */
    public function RemoveAudit($sid, $rule) {}

    /**
     * Removes the specified audit rule from the current  object.
     * @param \System\Security\Principal\SecurityIdentifier $sid The  for which to remove an audit rule.
     * @param \System\Security\AccessControl\ObjectAuditRule $rule The  for the rule to be removed.
     * @return void
     */
    public function RemoveAuditSpecific($sid, $rule) {}

}
