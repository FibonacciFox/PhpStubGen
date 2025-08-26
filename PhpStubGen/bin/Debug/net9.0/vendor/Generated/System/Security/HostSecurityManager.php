<?php
declare(strict_types=1);

namespace System\Security;

/**
 * Stub generated from .NET type System.Security.HostSecurityManager
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Allows the control and customization of security behavior for application domains.
 */
class HostSecurityManager
{
    /**
     * @var \System\Security\Policy\PolicyLevel
     * When overridden in a derived class, gets the security policy for the current application domain.
     */
    public $DomainPolicy;

    /**
     * @var \System\Security\HostSecurityManagerOptions
     * Gets the flag representing the security policy components of concern to the host.
     */
    public $Flags;

    /**
     * Determines whether an application should be executed.
     * @param \System\Security\Policy\Evidence $applicationEvidence The evidence for the application to be activated.
     * @param \System\Security\Policy\Evidence $activatorEvidence Optionally, the evidence for the activating application domain.
     * @param \System\Security\Policy\TrustManagerContext $context The trust context.
     * @return \System\Security\Policy\ApplicationTrust An object that contains trust information about the application.
     */
    public function DetermineApplicationTrust($applicationEvidence, $activatorEvidence, $context) {}

    /**
     * Provides the application domain evidence for an assembly being loaded.
     * @param \System\Security\Policy\Evidence $inputEvidence Additional evidence to add to the  evidence.
     * @return \System\Security\Policy\Evidence The evidence to be used for the .
     */
    public function ProvideAppDomainEvidence($inputEvidence) {}

    /**
     * Provides the assembly evidence for an assembly being loaded.
     * @param \System\Reflection\Assembly $loadedAssembly The loaded assembly.
     * @param \System\Security\Policy\Evidence $inputEvidence Additional evidence to add to the assembly evidence.
     * @return \System\Security\Policy\Evidence The evidence to be used for the assembly.
     */
    public function ProvideAssemblyEvidence($loadedAssembly, $inputEvidence) {}

    /**
     * Determines what permissions to grant to code based on the specified evidence.
     * @param \System\Security\Policy\Evidence $evidence The evidence set used to evaluate policy.
     * @return \System\Security\PermissionSet The permission set that can be granted by the security system.
     */
    public function ResolvePolicy($evidence) {}

    /**
     * Requests a specific evidence type for the application domain.
     * @param \System\Type $evidenceType The evidence type.
     * @return \System\Security\Policy\EvidenceBase The requested application domain evidence.
     */
    public function GenerateAppDomainEvidence($evidenceType) {}

    /**
     * Requests a specific evidence type for the assembly.
     * @param \System\Type $evidenceType The evidence type.
     * @param \System\Reflection\Assembly $assembly The target assembly.
     * @return \System\Security\Policy\EvidenceBase The requested assembly evidence.
     */
    public function GenerateAssemblyEvidence($evidenceType, $assembly) {}

    /**
     * Determines which evidence types the host can supply for the application domain, if requested.
     * @return array An array of evidence types.
     */
    public function GetHostSuppliedAppDomainEvidenceTypes() {}

    /**
     * Determines which evidence types the host can supply for the assembly, if requested.
     * @param \System\Reflection\Assembly $assembly The target assembly.
     * @return array An array of evidence types.
     */
    public function GetHostSuppliedAssemblyEvidenceTypes($assembly) {}

}
