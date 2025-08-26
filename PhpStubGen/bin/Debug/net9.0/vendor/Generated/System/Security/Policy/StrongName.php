<?php
declare(strict_types=1);

namespace System\Security\Policy;

/**
 * Stub generated from .NET type System.Security.Policy.StrongName
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides the strong name of a code assembly as evidence for policy evaluation. This class cannot be inherited.
 */
class StrongName extends \System\Security\Policy\EvidenceBase implements \System\Security\Policy\IIdentityPermissionFactory
{
    /**
     * @var string
     * Gets the simple name of the current .
     */
    public $Name;

    /**
     * @var \System\Security\Permissions\StrongNamePublicKeyBlob
     * Gets the  of the current .
     */
    public $PublicKey;

    /**
     * @var \System\Version
     * Gets the  of the current .
     */
    public $Version;

    /**
     * Creates an equivalent copy of the current .
     * @return \System\Object A new, identical copy of the current .
     */
    public function Copy() {}

    /**
     * Creates a  that corresponds to the current .
     * @param \System\Security\Policy\Evidence $evidence The  from which to construct the .
     * @return \System\Security\IPermission A  for the specified .
     */
    public function CreateIdentityPermission($evidence) {}

    /**
     * Determines whether the specified strong name is equal to the current strong name.
     * @param \System\Object $o The strong name to compare against the current strong name.
     * @return bool if the specified strong name is equal to the current strong name; otherwise, .
     */
    public function Equals($o) {}

    /**
     * Gets the hash code of the current .
     * @return int The hash code of the current .
     */
    public function GetHashCode() {}

    /**
     * Creates a string representation of the current .
     * @return string A representation of the current .
     */
    public function ToString() {}

}
