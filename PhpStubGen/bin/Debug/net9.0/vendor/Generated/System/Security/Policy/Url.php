<?php
declare(strict_types=1);

namespace System\Security\Policy;

/**
 * Stub generated from .NET type System.Security.Policy.Url
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides the URL from which a code assembly originates as evidence for policy evaluation. This class cannot be inherited.
 */
class Url extends \System\Security\Policy\EvidenceBase implements \System\Security\Policy\IIdentityPermissionFactory
{
    /**
     * @var string
     * Gets the URL from which the code assembly originates.
     */
    public $Value;

    /**
     * Creates a new copy of the evidence object.
     * @return \System\Object A new, identical copy of the evidence object.
     */
    public function Copy() {}

    /**
     * Creates an identity permission corresponding to the current instance of the  evidence class.
     * @param \System\Security\Policy\Evidence $evidence The evidence set from which to construct the identity permission.
     * @return \System\Security\IPermission A  for the specified  evidence.
     */
    public function CreateIdentityPermission($evidence) {}

    /**
     * Compares the current  evidence object to the specified object for equivalence.
     * @param \System\Object $o The  evidence object to test for equivalence with the current object.
     * @return bool if the two  objects are equal; otherwise, .
     */
    public function Equals($o) {}

    /**
     * Gets the hash code of the current URL.
     * @return int The hash code of the current URL.
     */
    public function GetHashCode() {}

    /**
     * Returns a string representation of the current .
     * @return string A representation of the current .
     */
    public function ToString() {}

}
