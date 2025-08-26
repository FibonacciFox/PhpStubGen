<?php
declare(strict_types=1);

namespace System\Security\Permissions;

/**
 * Stub generated from .NET type System.Security.Permissions.StrongNameIdentityPermissionAttribute
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Allows security actions for  to be applied to code using declarative security. This class cannot be inherited.
 */
class StrongNameIdentityPermissionAttribute extends \System\Security\Permissions\CodeAccessSecurityAttribute
{
    /**
     * @var string
     * Gets or sets the name of the strong name identity.
     */
    public $Name;

    /**
     * @var string
     * Gets or sets the public key value of the strong name identity expressed as a hexadecimal string.
     */
    public $PublicKey;

    /**
     * @var string
     * Gets or sets the version of the strong name identity.
     */
    public $Version;

    /**
     * Creates and returns a new .
     * @return \System\Security\IPermission A  that corresponds to this attribute.
     */
    public function CreatePermission() {}

}
