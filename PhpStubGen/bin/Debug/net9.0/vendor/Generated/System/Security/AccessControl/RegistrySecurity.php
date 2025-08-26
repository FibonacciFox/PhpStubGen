<?php
declare(strict_types=1);

namespace System\Security\AccessControl;

/**
 * Stub generated from .NET type System.Security.AccessControl.RegistrySecurity
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents the Windows access control security for a registry key. This class cannot be inherited.
 */
class RegistrySecurity extends \System\Security\AccessControl\NativeObjectSecurity
{
    /**
     * @var \System\Type
     * Gets the enumeration type that the  class uses to represent access rights.
     */
    public $AccessRightType;

    /**
     * @var \System\Type
     * Gets the type that the  class uses to represent access rules.
     */
    public $AccessRuleType;

    /**
     * @var \System\Type
     * Gets the type that the  class uses to represent audit rules.
     */
    public $AuditRuleType;

    /**
     * Creates a new access control rule for the specified user, with the specified access rights, access control, and flags.
     * @param \System\Security\Principal\IdentityReference $identityReference An  that identifies the user or group the rule applies to.
     * @param int $accessMask A bitwise combination of  values specifying the access rights to allow or deny, cast to an integer.
     * @param bool $isInherited A Boolean value specifying whether the rule is inherited.
     * @param \System\Security\AccessControl\InheritanceFlags $inheritanceFlags A bitwise combination of  values specifying how the rule is inherited by subkeys.
     * @param \System\Security\AccessControl\PropagationFlags $propagationFlags A bitwise combination of  values that modify the way the rule is inherited by subkeys. Meaningless if the value of  is .
     * @param \System\Security\AccessControl\AccessControlType $type One of the  values specifying whether the rights are allowed or denied.
     * @return \System\Security\AccessControl\AccessRule A  object representing the specified rights for the specified user.
     */
    public function AccessRuleFactory($identityReference, $accessMask, $isInherited, $inheritanceFlags, $propagationFlags, $type) {}

    /**
     * Creates a new audit rule, specifying the user the rule applies to, the access rights to audit, the inheritance and propagation of the rule, and the outcome that triggers the rule.
     * @param \System\Security\Principal\IdentityReference $identityReference An  that identifies the user or group the rule applies to.
     * @param int $accessMask A bitwise combination of  values specifying the access rights to audit, cast to an integer.
     * @param bool $isInherited A Boolean value specifying whether the rule is inherited.
     * @param \System\Security\AccessControl\InheritanceFlags $inheritanceFlags A bitwise combination of  values specifying how the rule is inherited by subkeys.
     * @param \System\Security\AccessControl\PropagationFlags $propagationFlags A bitwise combination of  values that modify the way the rule is inherited by subkeys. Meaningless if the value of  is .
     * @param \System\Security\AccessControl\AuditFlags $flags A bitwise combination of  values specifying whether to audit successful access, failed access, or both.
     * @return \System\Security\AccessControl\AuditRule A  object representing the specified audit rule for the specified user, with the specified flags. The return type of the method is the base class, , but the return value can be cast safely to the derived class.
     */
    public function AuditRuleFactory($identityReference, $accessMask, $isInherited, $inheritanceFlags, $propagationFlags, $flags) {}

    /**
     * Searches for a matching access control with which the new rule can be merged. If none are found, adds the new rule.
     * @param \System\Security\AccessControl\RegistryAccessRule $rule The access control rule to add.
     * @return void
     */
    public function AddAccessRule($rule) {}

    /**
     * Removes all access control rules with the same user and  (allow or deny) as the specified rule, and then adds the specified rule.
     * @param \System\Security\AccessControl\RegistryAccessRule $rule The  to add. The user and  of this rule determine the rules to remove before this rule is added.
     * @return void
     */
    public function SetAccessRule($rule) {}

    /**
     * Removes all access control rules with the same user as the specified rule, regardless of , and then adds the specified rule.
     * @param \System\Security\AccessControl\RegistryAccessRule $rule The  to add. The user specified by this rule determines the rules to remove before this rule is added.
     * @return void
     */
    public function ResetAccessRule($rule) {}

    /**
     * Searches for an access control rule with the same user and  (allow or deny) as the specified access rule, and with compatible inheritance and propagation flags; if such a rule is found, the rights contained in the specified access rule are removed from it.
     * @param \System\Security\AccessControl\RegistryAccessRule $rule A  that specifies the user and  to search for, and a set of inheritance and propagation flags that a matching rule, if found, must be compatible with. Specifies the rights to remove from the compatible rule, if found.
     * @return bool if a compatible rule is found; otherwise .
     */
    public function RemoveAccessRule($rule) {}

    /**
     * Searches for all access control rules with the same user and  (allow or deny) as the specified rule and, if found, removes them.
     * @param \System\Security\AccessControl\RegistryAccessRule $rule A  that specifies the user and  to search for. Any rights, inheritance flags, or propagation flags specified by this rule are ignored.
     * @return void
     */
    public function RemoveAccessRuleAll($rule) {}

    /**
     * Searches for an access control rule that exactly matches the specified rule and, if found, removes it.
     * @param \System\Security\AccessControl\RegistryAccessRule $rule The  to remove.
     * @return void
     */
    public function RemoveAccessRuleSpecific($rule) {}

    /**
     * Searches for an audit rule with which the new rule can be merged. If none are found, adds the new rule.
     * @param \System\Security\AccessControl\RegistryAuditRule $rule The audit rule to add. The user specified by this rule determines the search.
     * @return void
     */
    public function AddAuditRule($rule) {}

    /**
     * Removes all audit rules with the same user as the specified rule, regardless of the  value, and then adds the specified rule.
     * @param \System\Security\AccessControl\RegistryAuditRule $rule The  to add. The user specified by this rule determines the rules to remove before this rule is added.
     * @return void
     */
    public function SetAuditRule($rule) {}

    /**
     * Searches for an audit control rule with the same user as the specified rule, and with compatible inheritance and propagation flags; if a compatible rule is found, the rights contained in the specified rule are removed from it.
     * @param \System\Security\AccessControl\RegistryAuditRule $rule A  that specifies the user to search for, and a set of inheritance and propagation flags that a matching rule, if found, must be compatible with. Specifies the rights to remove from the compatible rule, if found.
     * @return bool if a compatible rule is found; otherwise, .
     */
    public function RemoveAuditRule($rule) {}

    /**
     * Searches for all audit rules with the same user as the specified rule and, if found, removes them.
     * @param \System\Security\AccessControl\RegistryAuditRule $rule A  that specifies the user to search for. Any rights, inheritance flags, or propagation flags specified by this rule are ignored.
     * @return void
     */
    public function RemoveAuditRuleAll($rule) {}

    /**
     * Searches for an audit rule that exactly matches the specified rule and, if found, removes it.
     * @param \System\Security\AccessControl\RegistryAuditRule $rule The  to be removed.
     * @return void
     */
    public function RemoveAuditRuleSpecific($rule) {}

}
