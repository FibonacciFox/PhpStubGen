<?php
declare(strict_types=1);

namespace System\Security\Policy;

/**
 * Stub generated from .NET type System.Security.Policy.CodeGroup
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents the abstract base class from which all implementations of code groups must derive.
 */
abstract class CodeGroup
{
    /**
     * @var string
     * Gets a string representation of the attributes of the policy statement for the code group.
     */
    public $AttributeString;

    /**
     * @var \System\Collections\IList
     * Gets or sets an ordered list of the child code groups of a code group.
     */
    public $Children;

    /**
     * @var string
     * Gets or sets the description of the code group.
     */
    public $Description;

    /**
     * @var \System\Security\Policy\IMembershipCondition
     * Gets or sets the code group's membership condition.
     */
    public $MembershipCondition;

    /**
     * @var string
     * When overridden in a derived class, gets the merge logic for the code group.
     */
    public $MergeLogic;

    /**
     * @var string
     * Gets or sets the name of the code group.
     */
    public $Name;

    /**
     * @var string
     * Gets the name of the named permission set for the code group.
     */
    public $PermissionSetName;

    /**
     * @var \System\Security\Policy\PolicyStatement
     * Gets or sets the policy statement associated with the code group.
     */
    public $PolicyStatement;

    /**
     * @method bool Equals(\System\Security\Policy\CodeGroup $cg, bool $compareChildren)
     * @method void FromXml(\System\Security\SecurityElement $e, \System\Security\Policy\PolicyLevel $level)
     * @method \System\Security\SecurityElement ToXml(\System\Security\Policy\PolicyLevel $level)
     */
    /**
     * Adds a child code group to the current code group.
     * @param \System\Security\Policy\CodeGroup $group The code group to be added as a child. This new child code group is added to the end of the list.
     * @return void
     */
    public function AddChild($group) {}

    /**
     * When overridden in a derived class, makes a deep copy of the current code group.
     * @return \System\Security\Policy\CodeGroup An equivalent copy of the current code group, including its membership conditions and child code groups.
     */
    public function Copy() {}

    /**
     * Determines whether the specified code group is equivalent to the current code group.
     * @param \System\Object $o The code group to compare with the current code group.
     * @return bool if the specified code group is equivalent to the current code group; otherwise, .
     */
    public function Equals($o) {}

    /**
     * Reconstructs a security object with a given state from an XML encoding.
     * @param \System\Security\SecurityElement $e The XML encoding to use to reconstruct the security object.
     * @return void
     */
    public function FromXml($e) {}

    /**
     * Gets the hash code of the current code group.
     * @return int The hash code of the current code group.
     */
    public function GetHashCode() {}

    /**
     * Removes the specified child code group.
     * @param \System\Security\Policy\CodeGroup $group The code group to be removed as a child.
     * @return void
     */
    public function RemoveChild($group) {}

    /**
     * When overridden in a derived class, resolves policy for the code group and its descendants for a set of evidence.
     * @param \System\Security\Policy\Evidence $evidence The evidence for the assembly.
     * @return \System\Security\Policy\PolicyStatement A policy statement that consists of the permissions granted by the code group with optional attributes, or  if the code group does not apply (the membership condition does not match the specified evidence).
     */
    public function Resolve($evidence) {}

    /**
     * When overridden in a derived class, resolves matching code groups.
     * @param \System\Security\Policy\Evidence $evidence The evidence for the assembly.
     * @return \System\Security\Policy\CodeGroup A  that is the root of the tree of matching code groups.
     */
    public function ResolveMatchingCodeGroups($evidence) {}

    /**
     * Creates an XML encoding of the security object and its current state.
     * @return \System\Security\SecurityElement An XML encoding of the security object, including any state information.
     */
    public function ToXml() {}

}
