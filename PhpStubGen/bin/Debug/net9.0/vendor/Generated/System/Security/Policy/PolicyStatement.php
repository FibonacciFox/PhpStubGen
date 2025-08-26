<?php
declare(strict_types=1);

namespace System\Security\Policy;

/**
 * Stub generated from .NET type System.Security.Policy.PolicyStatement
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents the statement of a  describing the permissions and other information that apply to code with a particular set of evidence. This class cannot be inherited.
 */
class PolicyStatement implements \System\Security\ISecurityEncodable, \System\Security\ISecurityPolicyEncodable
{
    /**
     * @var \System\Security\Policy\PolicyStatementAttribute
     * Gets or sets the attributes of the policy statement.
     */
    public $Attributes;

    /**
     * @var string
     * Gets a string representation of the attributes of the policy statement.
     */
    public $AttributeString;

    /**
     * @var \System\Security\PermissionSet
     * Gets or sets the  of the policy statement.
     */
    public $PermissionSet;

    /**
     * @method void FromXml(\System\Security\SecurityElement $et, \System\Security\Policy\PolicyLevel $level)
     * @method \System\Security\SecurityElement ToXml(\System\Security\Policy\PolicyLevel $level)
     */
    /**
     * Creates an equivalent copy of the current policy statement.
     * @return \System\Security\Policy\PolicyStatement A new copy of the  with  and  identical to those of the current .
     */
    public function Copy() {}

    /**
     * Determines whether the specified  object is equal to the current .
     * @param \System\Object $o The  object to compare with the current .
     * @return bool if the specified  is equal to the current  object; otherwise, .
     */
    public function Equals($o) {}

    /**
     * Reconstructs a security object with a given state from an XML encoding.
     * @param \System\Security\SecurityElement $et The XML encoding to use to reconstruct the security object.
     * @return void
     */
    public function FromXml($et) {}

    /**
     * Gets a hash code for the  object that is suitable for use in hashing algorithms and data structures such as a hash table.
     * @return int A hash code for the current  object.
     */
    public function GetHashCode() {}

    /**
     * Creates an XML encoding of the security object and its current state.
     * @return \System\Security\SecurityElement An XML encoding of the security object, including any state information.
     */
    public function ToXml() {}

}
