<?php
declare(strict_types=1);

namespace System\Security\Policy;

/**
 * Stub generated from .NET type System.Security.Policy.AllMembershipCondition
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a membership condition that matches all code. This class cannot be inherited.
 */
class AllMembershipCondition implements \System\Security\Policy\IMembershipCondition
{
    /**
     * @method void FromXml(\System\Security\SecurityElement $e, \System\Security\Policy\PolicyLevel $level)
     * @method \System\Security\SecurityElement ToXml(\System\Security\Policy\PolicyLevel $level)
     */
    /**
     * Determines whether the specified evidence satisfies the membership condition.
     * @param \System\Security\Policy\Evidence $evidence The evidence set against which to make the test.
     * @return bool Always .
     */
    public function Check($evidence) {}

    /**
     * Creates an equivalent copy of the membership condition.
     * @return \System\Security\Policy\IMembershipCondition A new, identical copy of the current membership condition.
     */
    public function Copy() {}

    /**
     * Determines whether the specified membership condition is an .
     * @param \System\Object $o The object to compare to .
     * @return bool if the specified membership condition is an ; otherwise, .
     */
    public function Equals($o) {}

    /**
     * Reconstructs a security object with a specified state from an XML encoding.
     * @param \System\Security\SecurityElement $e The XML encoding to use to reconstruct the security object.
     * @return void
     */
    public function FromXml($e) {}

    /**
     * Gets the hash code for the current membership condition.
     * @return int The hash code for the current membership condition.
     */
    public function GetHashCode() {}

    /**
     * Creates and returns a string representation of the membership condition.
     * @return string A representation of the membership condition.
     */
    public function ToString() {}

    /**
     * Creates an XML encoding of the security object and its current state.
     * @return \System\Security\SecurityElement An XML encoding of the security object, including any state information.
     */
    public function ToXml() {}

}
