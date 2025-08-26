<?php
declare(strict_types=1);

namespace System\Security\Policy;

/**
 * Stub generated from .NET type System.Security.Policy.Publisher
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides the Authenticode X.509v3 digital signature of a code assembly as evidence for policy evaluation. This class cannot be inherited.
 */
class Publisher extends \System\Security\Policy\EvidenceBase implements \System\Security\Policy\IIdentityPermissionFactory
{
    /**
     * @var \System\Security\Cryptography\X509Certificates\X509Certificate
     * Gets the publisher's Authenticode X.509v3 certificate.
     */
    public $Certificate;

    /**
     * Creates an equivalent copy of the .
     * @return \System\Object A new, identical copy of the .
     */
    public function Copy() {}

    /**
     * Creates an identity permission that corresponds to the current instance of the  class.
     * @param \System\Security\Policy\Evidence $evidence The  from which to construct the identity permission.
     * @return \System\Security\IPermission A  for the specified .
     */
    public function CreateIdentityPermission($evidence) {}

    /**
     * Compares the current  to the specified object for equivalence.
     * @param \System\Object $o The  to test for equivalence with the current object.
     * @return bool if the two instances of the  class are equal; otherwise, .
     */
    public function Equals($o) {}

    /**
     * Gets the hash code of the current .
     * @return int The hash code of the current .
     */
    public function GetHashCode() {}

    /**
     * Returns a string representation of the current .
     * @return string A representation of the current .
     */
    public function ToString() {}

}
