<?php
declare(strict_types=1);

namespace System\Security\Permissions;

/**
 * Stub generated from .NET type System.Security.Permissions.RegistryPermissionAttribute
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Allows security actions for  to be applied to code using declarative security. This class cannot be inherited.
 */
class RegistryPermissionAttribute extends \System\Security\Permissions\CodeAccessSecurityAttribute
{
    /**
     * @var string
     * Gets or sets full access for the specified registry keys.
     */
    public $All;

    /**
     * @var string
     * Gets or sets change access control for the specified registry keys.
     */
    public $ChangeAccessControl;

    /**
     * @var string
     * Gets or sets create-level access for the specified registry keys.
     */
    public $Create;

    /**
     * @var string
     * Gets or sets read access for the specified registry keys.
     */
    public $Read;

    /**
     * @var string
     * Gets or sets view access control for the specified registry keys.
     */
    public $ViewAccessControl;

    /**
     * @var string
     * Gets or sets a specified set of registry keys that can be viewed and modified.
     */
    public $ViewAndModify;

    /**
     * @var string
     * Gets or sets write access for the specified registry keys.
     */
    public $Write;

    /**
     * Creates and returns a new .
     * @return \System\Security\IPermission A  that corresponds to this attribute.
     */
    public function CreatePermission() {}

}
