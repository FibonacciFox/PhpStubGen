<?php
declare(strict_types=1);

namespace System\Security\Policy;

/**
 * Stub generated from .NET type System.Security.Policy.IMembershipCondition
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines the test to determine whether a code assembly is a member of a code group.
 */
interface IMembershipCondition extends \System\Security\ISecurityEncodable, \System\Security\ISecurityPolicyEncodable
{
    /**
     * Determines whether the specified evidence satisfies the membership condition.
     * @param \System\Security\Policy\Evidence $evidence The evidence set against which to make the test.
     * @return bool if the specified evidence satisfies the membership condition; otherwise, .
     */
    public function Check($evidence);

    /**
     * Creates an equivalent copy of the membership condition.
     * @return \System\Security\Policy\IMembershipCondition A new, identical copy of the current membership condition.
     */
    public function Copy();

    /**
     * Determines whether the specified  is equal to the current .
     * @param \System\Object $obj The  to compare with the current .
     * @return bool if the specified  is equal to the current ; otherwise, .
     */
    public function Equals($obj);

    /**
     * Creates and returns a string representation of the membership condition.
     * @return string A string representation of the state of the current membership condition.
     */
    public function ToString();

}
