<?php
declare(strict_types=1);

namespace System\Security\Policy;

/**
 * Stub generated from .NET type System.Security.Policy.UnionCodeGroup
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a code group whose policy statement is the union of the current code group's policy statement and the policy statement of all its matching child code groups. This class cannot be inherited.
 */
class UnionCodeGroup extends \System\Security\Policy\CodeGroup
{
    /**
     * @var string
     * Gets the merge logic.
     */
    public $MergeLogic;

    /**
     * Makes a deep copy of the current code group.
     * @return \System\Security\Policy\CodeGroup An equivalent copy of the current code group, including its membership conditions and child code groups.
     */
    public function Copy() {}

    /**
     * Resolves policy for the code group and its descendants for a set of evidence.
     * @param \System\Security\Policy\Evidence $evidence The evidence for the assembly.
     * @return \System\Security\Policy\PolicyStatement A policy statement consisting of the permissions granted by the code group with optional attributes, or  if the code group does not apply (the membership condition does not match the specified evidence).
     */
    public function Resolve($evidence) {}

    /**
     * Resolves matching code groups.
     * @param \System\Security\Policy\Evidence $evidence The evidence for the assembly.
     * @return \System\Security\Policy\CodeGroup The complete set of code groups that were matched by the evidence.
     */
    public function ResolveMatchingCodeGroups($evidence) {}

}
