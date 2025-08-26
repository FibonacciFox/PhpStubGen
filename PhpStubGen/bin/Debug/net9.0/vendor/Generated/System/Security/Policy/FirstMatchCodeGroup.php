<?php
declare(strict_types=1);

namespace System\Security\Policy;

/**
 * Stub generated from .NET type System.Security.Policy.FirstMatchCodeGroup
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Allows security policy to be defined by the union of the policy statement of a code group and that of the first child code group that matches. This class cannot be inherited.
 */
class FirstMatchCodeGroup extends \System\Security\Policy\CodeGroup
{
    /**
     * @var string
     * Gets the merge logic.
     */
    public $MergeLogic;

    /**
     * Makes a deep copy of the code group.
     * @return \System\Security\Policy\CodeGroup An equivalent copy of the code group, including its membership conditions and child code groups.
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
     * @return \System\Security\Policy\CodeGroup A  that is the root of the tree of matching code groups.
     */
    public function ResolveMatchingCodeGroups($evidence) {}

}
