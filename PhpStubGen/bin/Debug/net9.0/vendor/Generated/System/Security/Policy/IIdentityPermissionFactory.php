<?php
declare(strict_types=1);

namespace System\Security\Policy;

/**
 * Stub generated from .NET type System.Security.Policy.IIdentityPermissionFactory
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines the method that creates a new identity permission.
 */
interface IIdentityPermissionFactory
{
    /**
     * Creates a new identity permission for the specified evidence.
     * @param \System\Security\Policy\Evidence $evidence The evidence from which to create the new identity permission.
     * @return \System\Security\IPermission The new identity permission.
     */
    public function CreateIdentityPermission($evidence);

}
