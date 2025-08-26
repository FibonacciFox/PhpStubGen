<?php
declare(strict_types=1);

namespace System\Security\Policy;

/**
 * Stub generated from .NET type System.Security.Policy.PermissionRequestEvidence
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines evidence that represents permission requests. This class cannot be inherited.
 */
class PermissionRequestEvidence extends \System\Security\Policy\EvidenceBase
{
    /**
     * @var \System\Security\PermissionSet
     * Gets the permissions the code explicitly asks not to be granted.
     */
    public $DeniedPermissions;

    /**
     * @var \System\Security\PermissionSet
     * Gets the permissions the code can use if they are granted, but are not required.
     */
    public $OptionalPermissions;

    /**
     * @var \System\Security\PermissionSet
     * Gets the minimum permissions the code requires to run.
     */
    public $RequestedPermissions;

    /**
     * Creates an equivalent copy of the current .
     * @return \System\Security\Policy\PermissionRequestEvidence An equivalent copy of the current .
     */
    public function Copy() {}

    /**
     * Gets a string representation of the state of the .
     * @return string A representation of the state of the .
     */
    public function ToString() {}

}
