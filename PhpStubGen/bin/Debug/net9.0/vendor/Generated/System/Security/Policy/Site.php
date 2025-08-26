<?php
declare(strict_types=1);

namespace System\Security\Policy;

/**
 * Stub generated from .NET type System.Security.Policy.Site
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides the Web site from which a code assembly originates as evidence for policy evaluation. This class cannot be inherited.
 */
class Site extends \System\Security\Policy\EvidenceBase implements \System\Security\Policy\IIdentityPermissionFactory
{
    /**
     * @var string
     * Gets the website from which the code assembly originates.
     */
    public $Name;

    /**
     * Creates an equivalent copy of the  object.
     * @return \System\Object A new object that is identical to the current  object.
     */
    public function Copy() {}

    /**
     * Creates a new  object from the specified URL.
     * @param string $url The URL from which to create the new  object.
     * @return \System\Security\Policy\Site A new site object.
     */
    public static function CreateFromUrl($url) {}

    /**
     * Creates an identity permission that corresponds to the current  object.
     * @param \System\Security\Policy\Evidence $evidence The evidence from which to construct the identity permission.
     * @return \System\Security\IPermission A site identity permission for the current  object.
     */
    public function CreateIdentityPermission($evidence) {}

    /**
     * Compares the current  to the specified object for equivalence.
     * @param \System\Object $o The object to test for equivalence with the current object.
     * @return bool if the two instances of the  class are equal; otherwise, .
     */
    public function Equals($o) {}

    /**
     * Returns the hash code of the current website name.
     * @return int The hash code of the current website name.
     */
    public function GetHashCode() {}

    /**
     * Returns a string representation of the current  object.
     * @return string A representation of the current site.
     */
    public function ToString() {}

}
