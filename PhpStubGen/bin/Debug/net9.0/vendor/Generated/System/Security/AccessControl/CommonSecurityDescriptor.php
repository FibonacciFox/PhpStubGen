<?php
declare(strict_types=1);

namespace System\Security\AccessControl;

/**
 * Stub generated from .NET type System.Security.AccessControl.CommonSecurityDescriptor
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a security descriptor. A security descriptor includes an owner, a primary group, a Discretionary Access Control List (DACL), and a System Access Control List (SACL).
 */
class CommonSecurityDescriptor extends \System\Security\AccessControl\GenericSecurityDescriptor
{
    /**
     * @var bool
     * Gets a Boolean value that specifies whether the object associated with this  object is a container object.
     */
    public $IsContainer;

    /**
     * @var bool
     * Gets a Boolean value that specifies whether the object associated with this  object is a directory object.
     */
    public $IsDS;

    /**
     * @var \System\Security\AccessControl\ControlFlags
     * Gets values that specify behavior of the  object.
     */
    public $ControlFlags;

    /**
     * @var \System\Security\Principal\SecurityIdentifier
     * Gets or sets the owner of the object associated with this  object.
     */
    public $Owner;

    /**
     * @var \System\Security\Principal\SecurityIdentifier
     * Gets or sets the primary group for this  object.
     */
    public $Group;

    /**
     * @var \System\Security\AccessControl\SystemAcl
     * Gets or sets the System Access Control List (SACL) for this  object. The SACL contains audit rules.
     */
    public $SystemAcl;

    /**
     * @var \System\Security\AccessControl\DiscretionaryAcl
     * Gets or sets the discretionary access control list (DACL) for this  object. The DACL contains access rules.
     */
    public $DiscretionaryAcl;

    /**
     * @var bool
     * Gets a Boolean value that specifies whether the System Access Control List (SACL) associated with this  object is in canonical order.
     */
    public $IsSystemAclCanonical;

    /**
     * @var bool
     * Gets a Boolean value that specifies whether the Discretionary Access Control List (DACL) associated with this  object is in canonical order.
     */
    public $IsDiscretionaryAclCanonical;

    /**
     * Sets the inheritance protection for the System Access Control List (SACL) associated with this  object. SACLs that are protected do not inherit audit rules from parent containers.
     * @param bool $isProtected to protect the SACL from inheritance.
     * @param bool $preserveInheritance to keep inherited audit rules in the SACL;  to remove inherited audit rules from the SACL.
     * @return void
     */
    public function SetSystemAclProtection($isProtected, $preserveInheritance) {}

    /**
     * Sets the inheritance protection for the Discretionary Access Control List (DACL) associated with this  object. DACLs that are protected do not inherit access rules from parent containers.
     * @param bool $isProtected to protect the DACL from inheritance.
     * @param bool $preserveInheritance to keep inherited access rules in the DACL;  to remove inherited access rules from the DACL.
     * @return void
     */
    public function SetDiscretionaryAclProtection($isProtected, $preserveInheritance) {}

    /**
     * Removes all access rules for the specified security identifier from the Discretionary Access Control List (DACL) associated with this  object.
     * @param \System\Security\Principal\SecurityIdentifier $sid The security identifier for which to remove access rules.
     * @return void
     */
    public function PurgeAccessControl($sid) {}

    /**
     * Removes all audit rules for the specified security identifier from the System Access Control List (SACL) associated with this  object.
     * @param \System\Security\Principal\SecurityIdentifier $sid The security identifier for which to remove audit rules.
     * @return void
     */
    public function PurgeAudit($sid) {}

    /**
     * Sets the  property for this  instance and sets the  flag.
     * @param int $revision The revision level of the new  object.
     * @param int $trusted The number of Access Control Entries (ACEs) this  object can contain. This number is to be used only as a hint.
     * @return void
     */
    public function AddDiscretionaryAcl($revision, $trusted) {}

    /**
     * Sets the  property for this  instance and sets the  flag.
     * @param int $revision The revision level of the new  object.
     * @param int $trusted The number of Access Control Entries (ACEs) this  object can contain. This number should only be used as a hint.
     * @return void
     */
    public function AddSystemAcl($revision, $trusted) {}

}
