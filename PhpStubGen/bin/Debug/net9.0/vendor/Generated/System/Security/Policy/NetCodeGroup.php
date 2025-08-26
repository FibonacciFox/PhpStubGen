<?php
declare(strict_types=1);

namespace System\Security\Policy;

/**
 * Stub generated from .NET type System.Security.Policy.NetCodeGroup
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Grants Web permission to the site from which the assembly was downloaded. This class cannot be inherited.
 */
class NetCodeGroup extends \System\Security\Policy\CodeGroup
{
    /**
     * @var string
     * Gets a string representation of the attributes of the policy statement for the code group.
     */
    public $AttributeString;

    /**
     * @var string
     * Gets the logic to use for merging groups.
     */
    public $MergeLogic;

    /**
     * @var string
     * Gets the name of the  for the code group.
     */
    public $PermissionSetName;

    /**
     * Adds the specified connection access to the current code group.
     * @param string $originScheme A  containing the scheme to match against the code's scheme.
     * @param \System\Security\Policy\CodeConnectAccess $connectAccess A  that specifies the scheme and port code can use to connect back to its origin server.
     * @return void
     */
    public function AddConnectAccess($originScheme, $connectAccess) {}

    /**
     * Makes a deep copy of the current code group.
     * @return \System\Security\Policy\CodeGroup An equivalent copy of the current code group, including its membership conditions and child code groups.
     */
    public function Copy() {}

    /**
     * Determines whether the specified code group is equivalent to the current code group.
     * @param \System\Object $o The  object to compare with the current code group.
     * @return bool if the specified code group is equivalent to the current code group; otherwise, .
     */
    public function Equals($o) {}

    /**
     * Gets the connection access information for the current code group.
     * @return array A  array containing connection access information.
     */
    public function GetConnectAccessRules() {}

    /**
     * Gets the hash code of the current code group.
     * @return int The hash code of the current code group.
     */
    public function GetHashCode() {}

    /**
     * Removes all connection access information for the current code group.
     * @return void
     */
    public function ResetConnectAccess() {}

    /**
     * Resolves policy for the code group and its descendants for a set of evidence.
     * @param \System\Security\Policy\Evidence $evidence The  for the assembly.
     * @return \System\Security\Policy\PolicyStatement A  that consists of the permissions granted by the code group with optional attributes, or  if the code group does not apply (the membership condition does not match the specified evidence).
     */
    public function Resolve($evidence) {}

    /**
     * Resolves matching code groups.
     * @param \System\Security\Policy\Evidence $evidence The evidence for the assembly.
     * @return \System\Security\Policy\CodeGroup The complete set of code groups that were matched by the evidence.
     */
    public function ResolveMatchingCodeGroups($evidence) {}

}
