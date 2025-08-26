<?php
declare(strict_types=1);

namespace System\Security\Policy;

/**
 * Stub generated from .NET type System.Security.Policy.HashMembershipCondition
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Determines whether an assembly belongs to a code group by testing its hash value. This class cannot be inherited.
 */
class HashMembershipCondition implements \System\Runtime\Serialization\IDeserializationCallback, \System\Runtime\Serialization\ISerializable, \System\Security\Policy\IMembershipCondition
{
    /**
     * @var \System\Security\Cryptography\HashAlgorithm
     * Gets or sets the hash algorithm to use for the membership condition.
     */
    public $HashAlgorithm;

    /**
     * @var array
     * Gets or sets the hash value for which the membership condition tests.
     */
    public $HashValue;

    /**
     * @method void FromXml(\System\Security\SecurityElement $e, \System\Security\Policy\PolicyLevel $level)
     * @method \System\Security\SecurityElement ToXml(\System\Security\Policy\PolicyLevel $level)
     */
    /**
     * Determines whether the specified evidence satisfies the membership condition.
     * @param \System\Security\Policy\Evidence $evidence The evidence set against which to make the test.
     * @return bool if the specified evidence satisfies the membership condition; otherwise, .
     */
    public function Check($evidence) {}

    /**
     * Creates an equivalent copy of the membership condition.
     * @return \System\Security\Policy\IMembershipCondition A new, identical copy of the current membership condition.
     */
    public function Copy() {}

    /**
     * Determines whether the  and the  from the specified object are equivalent to the  and  contained in the current .
     * @param \System\Object $o The object to compare to the current .
     * @return bool if the  and  from the specified object is equivalent to the  and  contained in the current ; otherwise, .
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
     * @return string A string representation of the state of the membership condition.
     */
    public function ToString() {}

    /**
     * Creates an XML encoding of the security object and its current state.
     * @return \System\Security\SecurityElement An XML encoding of the security object, including any state information.
     */
    public function ToXml() {}

    /**
     * @param \System\Object $sender
     * @return void
     */
    public function OnDeserialization($sender) {}

    /**
     * @param \System\Runtime\Serialization\SerializationInfo $info
     * @param \System\Runtime\Serialization\StreamingContext $context
     * @return void
     */
    public function GetObjectData($info, $context) {}

}
