<?php
declare(strict_types=1);

namespace System\Security\Policy;

/**
 * Stub generated from .NET type System.Security.Policy.StrongNameMembershipCondition
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Determines whether an assembly belongs to a code group by testing its strong name. This class cannot be inherited.
 */
class StrongNameMembershipCondition implements \System\Security\Policy\IMembershipCondition
{
    /**
     * @var string
     * Gets or sets the simple name of the  for which the membership condition tests.
     */
    public $Name;

    /**
     * @var \System\Security\Permissions\StrongNamePublicKeyBlob
     * Gets or sets the  of the  for which the membership condition tests.
     */
    public $PublicKey;

    /**
     * @var \System\Version
     * Gets or sets the  of the  for which the membership condition tests.
     */
    public $Version;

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
     * Creates an equivalent copy of the current .
     * @return \System\Security\Policy\IMembershipCondition A new, identical copy of the current
     */
    public function Copy() {}

    /**
     * Determines whether the  from the specified object is equivalent to the  contained in the current .
     * @param \System\Object $o The object to compare to the current .
     * @return bool if the  from the specified object is equivalent to the  contained in the current ; otherwise, .
     */
    public function Equals($o) {}

    /**
     * Reconstructs a security object with a specified state from an XML encoding.
     * @param \System\Security\SecurityElement $e The XML encoding to use to reconstruct the security object.
     * @return void
     */
    public function FromXml($e) {}

    /**
     * Returns the hash code for the current .
     * @return int The hash code for the current .
     */
    public function GetHashCode() {}

    /**
     * Creates and returns a string representation of the current .
     * @return string A representation of the current .
     */
    public function ToString() {}

    /**
     * Creates an XML encoding of the security object and its current state.
     * @return \System\Security\SecurityElement An XML encoding of the security object, including any state information.
     */
    public function ToXml() {}

}
