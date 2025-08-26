<?php
declare(strict_types=1);

namespace System\Security\AccessControl;

/**
 * Stub generated from .NET type System.Security.AccessControl.ObjectSecurity
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides the ability to control access to objects without direct manipulation of Access Control Lists (ACLs). This class is the abstract base class for the  and  classes.
 */
abstract class ObjectSecurity
{
    /**
     * @var bool
     * Gets a Boolean value that specifies whether the Discretionary Access Control List (DACL) associated with this  object is protected.
     */
    public $AreAccessRulesProtected;

    /**
     * @var bool
     * Gets a Boolean value that specifies whether the System Access Control List (SACL) associated with this  object is protected.
     */
    public $AreAuditRulesProtected;

    /**
     * @var bool
     * Gets a Boolean value that specifies whether the access rules associated with this  object are in canonical order.
     */
    public $AreAccessRulesCanonical;

    /**
     * @var bool
     * Gets a Boolean value that specifies whether the audit rules associated with this  object are in canonical order.
     */
    public $AreAuditRulesCanonical;

    /**
     * @var \System\Type
     * Gets the  of the securable object associated with this  object.
     */
    public $AccessRightType;

    /**
     * @var \System\Type
     * Gets the  of the object associated with the access rules of this  object. The  object must be an object that can be cast as a  object.
     */
    public $AccessRuleType;

    /**
     * @var \System\Type
     * Gets the  object associated with the audit rules of this  object. The  object must be an object that can be cast as a  object.
     */
    public $AuditRuleType;

    /**
     * @method void SetSecurityDescriptorSddlForm(string $sddlForm, \System\Security\AccessControl\AccessControlSections $includeSections)
     * @method void SetSecurityDescriptorBinaryForm(array $binaryForm, \System\Security\AccessControl\AccessControlSections $includeSections)
     */
    /**
     * Gets the owner associated with the specified primary group.
     * @param \System\Type $targetType The primary group for which to get the owner.
     * @return \System\Security\Principal\IdentityReference The owner associated with the specified group.
     */
    public function GetOwner($targetType) {}

    /**
     * Sets the owner for the security descriptor associated with this  object.
     * @param \System\Security\Principal\IdentityReference $identity The owner to set.
     * @return void
     */
    public function SetOwner($identity) {}

    /**
     * Gets the primary group associated with the specified owner.
     * @param \System\Type $targetType The owner for which to get the primary group.
     * @return \System\Security\Principal\IdentityReference The primary group associated with the specified owner.
     */
    public function GetGroup($targetType) {}

    /**
     * Sets the primary group for the security descriptor associated with this  object.
     * @param \System\Security\Principal\IdentityReference $identity The primary group to set.
     * @return void
     */
    public function SetGroup($identity) {}

    /**
     * Removes all access rules associated with the specified .
     * @param \System\Security\Principal\IdentityReference $identity The  for which to remove all access rules.
     * @return void
     */
    public function PurgeAccessRules($identity) {}

    /**
     * Removes all audit rules associated with the specified .
     * @param \System\Security\Principal\IdentityReference $identity The  for which to remove all audit rules.
     * @return void
     */
    public function PurgeAuditRules($identity) {}

    /**
     * Sets or removes protection of the access rules associated with this  object. Protected access rules cannot be modified by parent objects through inheritance.
     * @param bool $isProtected to protect the access rules associated with this  object from inheritance;  to allow inheritance.
     * @param bool $preserveInheritance to preserve inherited access rules;  to remove inherited access rules. This parameter is ignored if  is .
     * @return void
     */
    public function SetAccessRuleProtection($isProtected, $preserveInheritance) {}

    /**
     * Sets or removes protection of the audit rules associated with this  object. Protected audit rules cannot be modified by parent objects through inheritance.
     * @param bool $isProtected to protect the audit rules associated with this  object from inheritance;  to allow inheritance.
     * @param bool $preserveInheritance to preserve inherited audit rules;  to remove inherited audit rules. This parameter is ignored if  is .
     * @return void
     */
    public function SetAuditRuleProtection($isProtected, $preserveInheritance) {}

    /**
     * Returns a Boolean value that specifies whether the security descriptor associated with this   object can be converted to the Security Descriptor Definition Language (SDDL) format.
     * @return bool if the security descriptor associated with this   object can be converted to the Security Descriptor Definition Language (SDDL) format; otherwise, .
     */
    public static function IsSddlConversionSupported() {}

    /**
     * Returns the Security Descriptor Definition Language (SDDL) representation of the specified sections of the security descriptor associated with this  object.
     * @param \System\Security\AccessControl\AccessControlSections $includeSections Specifies which sections (access rules, audit rules, primary group, owner) of the security descriptor to get.
     * @return string The SDDL representation of the specified sections of the security descriptor associated with this  object.
     */
    public function GetSecurityDescriptorSddlForm($includeSections) {}

    /**
     * Sets the security descriptor for this  object from the specified Security Descriptor Definition Language (SDDL) string.
     * @param string $sddlForm The SDDL string from which to set the security descriptor.
     * @return void
     */
    public function SetSecurityDescriptorSddlForm($sddlForm) {}

    /**
     * Returns an array of byte values that represents the security descriptor information for this  object.
     * @return array An array of byte values that represents the security descriptor for this  object. This method returns  if there is no security information in this  object.
     */
    public function GetSecurityDescriptorBinaryForm() {}

    /**
     * Sets the security descriptor for this  object from the specified array of byte values.
     * @param array $binaryForm The array of bytes from which to set the security descriptor.
     * @return void
     */
    public function SetSecurityDescriptorBinaryForm($binaryForm) {}

    /**
     * Initializes a new instance of the  class with the specified values.
     * @param \System\Security\Principal\IdentityReference $identityReference The identity to which the access rule applies.  It must be an object that can be cast as a .
     * @param int $accessMask The access mask of this rule. The access mask is a 32-bit collection of anonymous bits, the meaning of which is defined by the individual integrators.
     * @param bool $isInherited true if this rule is inherited from a parent container.
     * @param \System\Security\AccessControl\InheritanceFlags $inheritanceFlags Specifies the inheritance properties of the access rule.
     * @param \System\Security\AccessControl\PropagationFlags $propagationFlags Specifies whether inherited access rules are automatically propagated. The propagation flags are ignored if  is set to .
     * @param \System\Security\AccessControl\AccessControlType $type Specifies the valid access control type.
     * @return \System\Security\AccessControl\AccessRule The  object that this method creates.
     */
    public function AccessRuleFactory($identityReference, $accessMask, $isInherited, $inheritanceFlags, $propagationFlags, $type) {}

    /**
     * Initializes a new instance of the  class with the specified values.
     * @param \System\Security\Principal\IdentityReference $identityReference The identity to which the audit rule applies.  It must be an object that can be cast as a .
     * @param int $accessMask The access mask of this rule. The access mask is a 32-bit collection of anonymous bits, the meaning of which is defined by the individual integrators.
     * @param bool $isInherited if this rule is inherited from a parent container.
     * @param \System\Security\AccessControl\InheritanceFlags $inheritanceFlags Specifies the inheritance properties of the audit rule.
     * @param \System\Security\AccessControl\PropagationFlags $propagationFlags Specifies whether inherited audit rules are automatically propagated. The propagation flags are ignored if  is set to .
     * @param \System\Security\AccessControl\AuditFlags $flags Specifies the conditions for which the rule is audited.
     * @return \System\Security\AccessControl\AuditRule The  object that this method creates.
     */
    public function AuditRuleFactory($identityReference, $accessMask, $isInherited, $inheritanceFlags, $propagationFlags, $flags) {}

}
