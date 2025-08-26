<?php
declare(strict_types=1);

namespace System\Security\Policy;

/**
 * Stub generated from .NET type System.Security.Policy.Zone
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides the security zone of a code assembly as evidence for policy evaluation. This class cannot be inherited.
 */
class Zone extends \System\Security\Policy\EvidenceBase implements \System\Security\Policy\IIdentityPermissionFactory
{
    /**
     * @var \System\Security\SecurityZone
     * Gets the zone from which the code assembly originates.
     */
    public $SecurityZone;

    /**
     * Creates an equivalent copy of the evidence object.
     * @return \System\Object A new, identical copy of the evidence object.
     */
    public function Copy() {}

    /**
     * Creates a new zone with the specified URL.
     * @param string $url The URL from which to create the zone.
     * @return \System\Security\Policy\Zone A new zone with the specified URL.
     */
    public static function CreateFromUrl($url) {}

    /**
     * Creates an identity permission that corresponds to the current instance of the  evidence class.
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
     * Gets the hash code of the current zone.
     * @return int The hash code of the current zone.
     */
    public function GetHashCode() {}

    /**
     * Returns a string representation of the current .
     * @return string A representation of the current .
     */
    public function ToString() {}

}
