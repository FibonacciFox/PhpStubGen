<?php
declare(strict_types=1);

namespace System\Security\Policy;

/**
 * Stub generated from .NET type System.Security.Policy.PolicyLevel
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents the security policy levels for the common language runtime. This class cannot be inherited.
 */
class PolicyLevel
{
    /**
     * @var \System\Collections\IList
     * Gets a list of  objects used to determine whether an assembly is a member of the group of assemblies used to evaluate security policy.
     */
    public $FullTrustAssemblies;

    /**
     * @var string
     * Gets a descriptive label for the policy level.
     */
    public $Label;

    /**
     * @var \System\Collections\IList
     * Gets a list of named permission sets defined for the policy level.
     */
    public $NamedPermissionSets;

    /**
     * @var \System\Security\Policy\CodeGroup
     * Gets or sets the root code group for the policy level.
     */
    public $RootCodeGroup;

    /**
     * @var string
     * Gets the path where the policy file is stored.
     */
    public $StoreLocation;

    /**
     * @var \System\Security\PolicyLevelType
     * Gets the type of the policy level.
     */
    public $Type;

    /**
     * @method void AddFullTrustAssembly(\System\Security\Policy\StrongNameMembershipCondition $snMC)
     * @method void RemoveFullTrustAssembly(\System\Security\Policy\StrongNameMembershipCondition $snMC)
     * @method \System\Security\NamedPermissionSet RemoveNamedPermissionSet(string $name)
     */
    /**
     * Adds a  corresponding to the specified  to the list of  objects used to determine whether an assembly is a member of the group of assemblies that should not be evaluated.
     * @param \System\Security\Policy\StrongName $sn The  used to create the  to add to the list of  objects used to determine whether an assembly is a member of the group of assemblies that should not be evaluated.
     * @return void
     */
    public function AddFullTrustAssembly($sn) {}

    /**
     * Adds a  to the current policy level.
     * @param \System\Security\NamedPermissionSet $permSet The  to add to the current policy level.
     * @return void
     */
    public function AddNamedPermissionSet($permSet) {}

    /**
     * Replaces a  in the current policy level with the specified .
     * @param string $name The name of the  to replace.
     * @param \System\Security\PermissionSet $pSet The  that replaces the  specified by the  parameter.
     * @return \System\Security\NamedPermissionSet A copy of the  that was replaced.
     */
    public function ChangeNamedPermissionSet($name, $pSet) {}

    /**
     * Creates a new policy level for use at the application domain policy level.
     * @return \System\Security\Policy\PolicyLevel The newly created .
     */
    public static function CreateAppDomainLevel() {}

    /**
     * Reconstructs a security object with a given state from an XML encoding.
     * @param \System\Security\SecurityElement $e The XML encoding to use to reconstruct the security object.
     * @return void
     */
    public function FromXml($e) {}

    /**
     * Returns the  in the current policy level with the specified name.
     * @param string $name The name of the  to find.
     * @return \System\Security\NamedPermissionSet The  in the current policy level with the specified name, if found; otherwise, .
     */
    public function GetNamedPermissionSet($name) {}

    /**
     * Replaces the configuration file for this  with the last backup (reflecting the state of policy prior to the last time it was saved) and returns it to the state of the last save.
     * @return void
     */
    public function Recover() {}

    /**
     * Removes an assembly with the specified  from the list of assemblies the policy level uses to evaluate policy.
     * @param \System\Security\Policy\StrongName $sn The  of the assembly to remove from the list of assemblies used to evaluate policy.
     * @return void
     */
    public function RemoveFullTrustAssembly($sn) {}

    /**
     * Removes the specified  from the current policy level.
     * @param \System\Security\NamedPermissionSet $permSet The  to remove from the current policy level.
     * @return \System\Security\NamedPermissionSet The  that was removed.
     */
    public function RemoveNamedPermissionSet($permSet) {}

    /**
     * Returns the current policy level to the default state.
     * @return void
     */
    public function Reset() {}

    /**
     * Resolves policy based on evidence for the policy level, and returns the resulting .
     * @param \System\Security\Policy\Evidence $evidence The  used to resolve the .
     * @return \System\Security\Policy\PolicyStatement The resulting .
     */
    public function Resolve($evidence) {}

    /**
     * Resolves policy at the policy level and returns the root of a code group tree that matches the evidence.
     * @param \System\Security\Policy\Evidence $evidence The  used to resolve policy.
     * @return \System\Security\Policy\CodeGroup A  representing the root of a tree of code groups matching the specified evidence.
     */
    public function ResolveMatchingCodeGroups($evidence) {}

    /**
     * Creates an XML encoding of the security object and its current state.
     * @return \System\Security\SecurityElement An XML encoding of the security object, including any state information.
     */
    public function ToXml() {}

}
