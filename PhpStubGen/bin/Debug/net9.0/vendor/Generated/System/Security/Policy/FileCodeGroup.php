<?php
declare(strict_types=1);

namespace System\Security\Policy;

/**
 * Stub generated from .NET type System.Security.Policy.FileCodeGroup
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Grants permission to manipulate files located in the code assemblies to code assemblies that match the membership condition. This class cannot be inherited.
 */
class FileCodeGroup extends \System\Security\Policy\CodeGroup
{
    /**
     * @var string
     * Gets a string representation of the attributes of the policy statement for the code group.
     */
    public $AttributeString;

    /**
     * @var string
     * Gets the merge logic.
     */
    public $MergeLogic;

    /**
     * @var string
     * Gets the name of the named permission set for the code group.
     */
    public $PermissionSetName;

    /**
     * Makes a deep copy of the current code group.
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
     * Gets the hash code of the current code group.
     * @return int The hash code of the current code group.
     */
    public function GetHashCode() {}

    /**
     * Resolves policy for the code group and its descendants for a set of evidence.
     * @param \System\Security\Policy\Evidence $evidence The evidence for the assembly.
     * @return \System\Security\Policy\PolicyStatement A policy statement consisting of the permissions granted by the code group with optional attributes, or  if the code group does not apply (the membership condition does not match the specified evidence).
     */
    public function Resolve($evidence) {}

    /**
     * Resolves matching code groups.
     * @param \System\Security\Policy\Evidence $evidence The evidence for the assembly.
     * @return \System\Security\Policy\CodeGroup A  that is the root of the tree of matching code groups.
     */
    public function ResolveMatchingCodeGroups($evidence) {}

}
