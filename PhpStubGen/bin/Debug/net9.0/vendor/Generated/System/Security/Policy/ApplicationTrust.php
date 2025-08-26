<?php
declare(strict_types=1);

namespace System\Security\Policy;

/**
 * Stub generated from .NET type System.Security.Policy.ApplicationTrust
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Encapsulates security decisions about an application. This class cannot be inherited.
 */
class ApplicationTrust extends \System\Security\Policy\EvidenceBase implements \System\Security\ISecurityEncodable
{
    /**
     * @var \System\ApplicationIdentity
     * Gets or sets the application identity for the application trust object.
     */
    public $ApplicationIdentity;

    /**
     * @var \System\Security\Policy\PolicyStatement
     * Gets or sets the policy statement defining the default grant set.
     */
    public $DefaultGrantSet;

    /**
     * @var \System\Object
     * Gets or sets extra security information about the application.
     */
    public $ExtraInfo;

    /**
     * @var bool
     * Gets or sets a value indicating whether the application has the required permission grants and is trusted to run.
     */
    public $IsApplicationTrustedToRun;

    /**
     * @var bool
     * Gets or sets a value indicating whether application trust information is persisted.
     */
    public $Persist;

    /**
     * Reconstructs an  object with a given state from an XML encoding.
     * @param \System\Security\SecurityElement $element The XML encoding to use to reconstruct the  object.
     * @return void
     */
    public function FromXml($element) {}

    /**
     * Creates an XML encoding of the  object and its current state.
     * @return \System\Security\SecurityElement An XML encoding of the security object, including any state information.
     */
    public function ToXml() {}

}
