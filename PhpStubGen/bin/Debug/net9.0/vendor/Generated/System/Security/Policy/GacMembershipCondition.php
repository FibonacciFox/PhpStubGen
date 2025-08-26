<?php
declare(strict_types=1);

namespace System\Security\Policy;

/**
 * Stub generated from .NET type System.Security.Policy.GacMembershipCondition
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Determines whether an assembly belongs to a code group by testing its global assembly cache membership. This class cannot be inherited.
 */
class GacMembershipCondition implements \System\Security\Policy\IMembershipCondition
{
    /**
     * @method void FromXml(\System\Security\SecurityElement $e, \System\Security\Policy\PolicyLevel $level)
     * @method \System\Security\SecurityElement ToXml(\System\Security\Policy\PolicyLevel $level)
     */
    /**
     * Indicates whether the specified evidence satisfies the membership condition.
     * @param \System\Security\Policy\Evidence $evidence The  against which to make the test.
     * @return bool if the specified evidence satisfies the membership condition; otherwise, .
     */
    public function Check($evidence) {}

    /**
     * Creates an equivalent copy of the membership condition.
     * @return \System\Security\Policy\IMembershipCondition A new  object.
     */
    public function Copy() {}

    /**
     * Indicates whether the current object is equivalent to the specified object.
     * @param \System\Object $o The object to compare with the current object.
     * @return bool if  is a ; otherwise, .
     */
    public function Equals($o) {}

    /**
     * Uses the specified XML encoding to reconstruct a security object.
     * @param \System\Security\SecurityElement $e The  that contains the XML encoding to use to reconstruct the security object.
     * @return void
     */
    public function FromXml($e) {}

    /**
     * Gets a hash code for the current membership condition.
     * @return int 0 (zero).
     */
    public function GetHashCode() {}

    /**
     * Returns a string representation of the membership condition.
     * @return string A string representation of the membership condition.
     */
    public function ToString() {}

    /**
     * Creates an XML encoding of the security object and its current state.
     * @return \System\Security\SecurityElement A  that contains the XML encoding of the security object, including any state information.
     */
    public function ToXml() {}

}
