<?php
declare(strict_types=1);

namespace System\Security\Permissions;

/**
 * Stub generated from .NET type System.Security.Permissions.PrincipalPermissionAttribute
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Allows security actions for  to be applied to code using declarative security. This class cannot be inherited.
 */
class PrincipalPermissionAttribute extends \System\Security\Permissions\CodeAccessSecurityAttribute
{
    /**
     * @var bool
     * Gets or sets a value indicating whether the current principal has been authenticated by the underlying role-based security provider.
     */
    public $Authenticated;

    /**
     * @var string
     * Gets or sets the name of the identity associated with the current principal.
     */
    public $Name;

    /**
     * @var string
     * Gets or sets membership in a specified security role.
     */
    public $Role;

    /**
     * Creates and returns a new .
     * @return \System\Security\IPermission A  that corresponds to this attribute.
     */
    public function CreatePermission() {}

}
