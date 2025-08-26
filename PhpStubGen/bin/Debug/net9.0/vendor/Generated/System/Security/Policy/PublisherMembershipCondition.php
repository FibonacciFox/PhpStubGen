<?php
declare(strict_types=1);

namespace System\Security\Policy;

/**
 * Stub generated from .NET type System.Security.Policy.PublisherMembershipCondition
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Determines whether an assembly belongs to a code group by testing its software publisher's Authenticode X.509v3 certificate. This class cannot be inherited.
 */
class PublisherMembershipCondition implements \System\Security\Policy\IMembershipCondition
{
    /**
     * @var \System\Security\Cryptography\X509Certificates\X509Certificate
     * Gets or sets the Authenticode X.509v3 certificate for which the membership condition tests.
     */
    public $Certificate;

    /**
     * @method void FromXml(\System\Security\SecurityElement $e, \System\Security\Policy\PolicyLevel $level)
     * @method \System\Security\SecurityElement ToXml(\System\Security\Policy\PolicyLevel $level)
     */
    /**
     * Determines whether the specified evidence satisfies the membership condition.
     * @param \System\Security\Policy\Evidence $evidence The  against which to make the test.
     * @return bool if the specified evidence satisfies the membership condition; otherwise, .
     */
    public function Check($evidence) {}

    /**
     * Creates an equivalent copy of the membership condition.
     * @return \System\Security\Policy\IMembershipCondition A new, identical copy of the current membership condition.
     */
    public function Copy() {}

    /**
     * Determines whether the publisher certificate from the specified object is equivalent to the publisher certificate contained in the current .
     * @param \System\Object $o The object to compare to the current .
     * @return bool if the publisher certificate from the specified object is equivalent to the publisher certificate contained in the current ; otherwise, .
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
     * Creates and returns a string representation of the .
     * @return string A representation of the .
     */
    public function ToString() {}

    /**
     * Creates an XML encoding of the security object and its current state.
     * @return \System\Security\SecurityElement An XML encoding of the security object, including any state information.
     */
    public function ToXml() {}

}
