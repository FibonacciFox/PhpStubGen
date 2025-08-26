<?php
declare(strict_types=1);

namespace System\Security\Policy;

/**
 * Stub generated from .NET type System.Security.Policy.GacInstalled
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Confirms that a code assembly originates in the global assembly cache (GAC) as evidence for policy evaluation. This class cannot be inherited.
 */
class GacInstalled extends \System\Security\Policy\EvidenceBase implements \System\Security\Policy\IIdentityPermissionFactory
{
    /**
     * Creates an equivalent copy of the current object.
     * @return \System\Object An equivalent copy of .
     */
    public function Copy() {}

    /**
     * Creates a new identity permission that corresponds to the current object.
     * @param \System\Security\Policy\Evidence $evidence The  from which to construct the identity permission.
     * @return \System\Security\IPermission A new identity permission that corresponds to the current object.
     */
    public function CreateIdentityPermission($evidence) {}

    /**
     * Indicates whether the current object is equivalent to the specified object.
     * @param \System\Object $o The object to compare with the current object.
     * @return bool if  is a  object; otherwise, .
     */
    public function Equals($o) {}

    /**
     * Returns a hash code for the current object.
     * @return int A hash code for the current object.
     */
    public function GetHashCode() {}

    /**
     * Returns a string representation of the current  object.
     * @return string A string representation of the current object.
     */
    public function ToString() {}

}
