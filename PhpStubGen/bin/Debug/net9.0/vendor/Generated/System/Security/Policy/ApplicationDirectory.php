<?php
declare(strict_types=1);

namespace System\Security\Policy;

/**
 * Stub generated from .NET type System.Security.Policy.ApplicationDirectory
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides the application directory as evidence for policy evaluation. This class cannot be inherited.
 */
class ApplicationDirectory extends \System\Security\Policy\EvidenceBase
{
    /**
     * @var string
     * Gets the path of the application directory.
     */
    public $Directory;

    /**
     * Creates a new copy of the .
     * @return \System\Object A new, identical copy of the .
     */
    public function Copy() {}

    /**
     * Determines whether instances of the same type of an evidence object are equivalent.
     * @param \System\Object $o An object of same type as the current evidence object.
     * @return bool if the two instances are equivalent; otherwise, .
     */
    public function Equals($o) {}

    /**
     * Gets the hash code of the current application directory.
     * @return int The hash code of the current application directory.
     */
    public function GetHashCode() {}

    /**
     * Gets a string representation of the state of the  evidence object.
     * @return string A representation of the state of the  evidence object.
     */
    public function ToString() {}

}
