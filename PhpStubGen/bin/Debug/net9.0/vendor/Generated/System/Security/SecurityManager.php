<?php
declare(strict_types=1);

namespace System\Security;

/**
 * Stub generated from .NET type System.Security.SecurityManager
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides the main access point for classes interacting with the security system. This class cannot be inherited.
 */
abstract class SecurityManager
{
    /**
     * @var bool
     * Gets or sets a value indicating whether code must have  in order to execute.
     */
    public static $CheckExecutionRights;

    /**
     * @var bool
     * Gets or sets a value indicating whether security is enabled.
     */
    public static $SecurityEnabled;

    /**
     * @method \System\Security\PermissionSet ResolvePolicy(array $evidences)
     */
    /**
     * Determines whether the current thread requires a security context capture if its security state has to be re-created at a later point in time.
     * @return bool if the stack contains no partially trusted application domains, no partially trusted assemblies, and no currently active  or  modifiers;  if the common language runtime cannot guarantee that the stack contains none of these.
     */
    public static function CurrentThreadRequiresSecurityContextCapture() {}

    /**
     * Gets a permission set that is safe to grant to an application that has the provided evidence.
     * @param \System\Security\Policy\Evidence $evidence The host evidence to match to a permission set.
     * @return \System\Security\PermissionSet A permission set that can be used as a grant set for the application that has the provided evidence.
     */
    public static function GetStandardSandbox($evidence) {}

    /**
     * Determines whether a permission is granted to the caller.
     * @param \System\Security\IPermission $perm The permission to test against the grant of the caller.
     * @return bool if the permissions granted to the caller include the permission ; otherwise, .
     */
    public static function IsGranted($perm) {}

    /**
     * Loads a  from the specified file.
     * @param string $path The physical file path to a file containing the security policy information.
     * @param \System\Security\PolicyLevelType $type One of the enumeration values that specifies the type of the policy level to be loaded.
     * @return \System\Security\Policy\PolicyLevel The loaded policy level.
     */
    public static function LoadPolicyLevelFromFile($path, $type) {}

    /**
     * Loads a  from the specified string.
     * @param string $str The XML representation of a security policy level in the same form in which it appears in a configuration file.
     * @param \System\Security\PolicyLevelType $type One of the enumeration values that specifies the type of the policy level to be loaded.
     * @return \System\Security\Policy\PolicyLevel The loaded policy level.
     */
    public static function LoadPolicyLevelFromString($str, $type) {}

    /**
     * Provides an enumerator to access the security policy hierarchy by levels, such as computer policy and user policy.
     * @return \System\Collections\IEnumerator An enumerator for  objects that compose the security policy hierarchy.
     */
    public static function PolicyHierarchy() {}

    /**
     * Determines what permissions to grant to code based on the specified evidence.
     * @param \System\Security\Policy\Evidence $evidence The evidence set used to evaluate policy.
     * @return \System\Security\PermissionSet The set of permissions that can be granted by the security system.
     */
    public static function ResolvePolicy($evidence) {}

    /**
     * Gets a collection of code groups matching the specified evidence.
     * @param \System\Security\Policy\Evidence $evidence The evidence set against which the policy is evaluated.
     * @return \System\Collections\IEnumerator An enumeration of the set of code groups matching the evidence.
     */
    public static function ResolvePolicyGroups($evidence) {}

    /**
     * Determines which permissions to grant to code based on the specified evidence, excluding the policy for the  level.
     * @param \System\Security\Policy\Evidence $evidence The evidence set used to evaluate policy.
     * @return \System\Security\PermissionSet The set of permissions that can be granted by the security system.
     */
    public static function ResolveSystemPolicy($evidence) {}

    /**
     * Saves the modified security policy state.
     * @return void
     */
    public static function SavePolicy() {}

    /**
     * Saves a modified security policy level loaded with .
     * @param \System\Security\Policy\PolicyLevel $level The policy level object to be saved.
     * @return void
     */
    public static function SavePolicyLevel($level) {}

}
