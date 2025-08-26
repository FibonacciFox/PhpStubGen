<?php
declare(strict_types=1);

namespace System\Security\AccessControl;

/**
 * Stub generated from .NET type System.Security.AccessControl.GenericSecurityDescriptor
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a security descriptor. A security descriptor includes an owner, a primary group, a Discretionary Access Control List (DACL), and a System Access Control List (SACL).
 */
abstract class GenericSecurityDescriptor
{
    /**
     * @var int
     * Gets the revision level of the  object.
     */
    public static $Revision;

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
     * @var int
     * Gets the length, in bytes, of the binary representation of the current  object. This length should be used before marshaling the ACL into a binary array with the  method.
     */
    public $BinaryLength;

    /**
     * Returns a boolean value that specifies whether the security descriptor associated with this   object can be converted to the Security Descriptor Definition Language (SDDL) format.
     * @return bool if the security descriptor associated with this   object can be converted to the Security Descriptor Definition Language (SDDL) format; otherwise, .
     */
    public static function IsSddlConversionSupported() {}

    /**
     * Returns the Security Descriptor Definition Language (SDDL) representation of the specified sections of the security descriptor that this  object represents.
     * @param \System\Security\AccessControl\AccessControlSections $includeSections Specifies which sections (access rules, audit rules, primary group, owner) of the security descriptor to get.
     * @return string The SDDL representation of the specified sections of the security descriptor associated with this  object.
     */
    public function GetSddlForm($includeSections) {}

    /**
     * Returns an array of byte values that represents the information contained in this  object.
     * @param array $binaryForm The byte array into which the contents of the  is marshaled.
     * @param int $offset The offset at which to start marshaling.
     * @return void
     */
    public function GetBinaryForm($binaryForm, $offset) {}

}
