<?php
declare(strict_types=1);

namespace System\Security\AccessControl;

/**
 * Stub generated from .NET type System.Security.AccessControl.RawSecurityDescriptor
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a security descriptor. A security descriptor includes an owner, a primary group, a Discretionary Access Control List (DACL), and a System Access Control List (SACL).
 */
class RawSecurityDescriptor extends \System\Security\AccessControl\GenericSecurityDescriptor
{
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
     * @var \System\Security\AccessControl\RawAcl
     * Gets or sets the System Access Control List (SACL) for this  object. The SACL contains audit rules.
     */
    public $SystemAcl;

    /**
     * @var \System\Security\AccessControl\RawAcl
     * Gets or sets the Discretionary Access Control List (DACL) for this  object. The DACL contains access rules.
     */
    public $DiscretionaryAcl;

    /**
     * @var int
     * Gets or sets a byte value that represents the resource manager control bits associated with this  object.
     */
    public $ResourceManagerControl;

    /**
     * Sets the  property of this  object to the specified value.
     * @param \System\Security\AccessControl\ControlFlags $flags One or more values of the  enumeration combined with a logical OR operation.
     * @return void
     */
    public function SetFlags($flags) {}

}
