<?php
declare(strict_types=1);

namespace System\Security\Permissions;

/**
 * Stub generated from .NET type System.Security.Permissions.TypeDescriptorPermissionAttribute
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Determines the permission flags that apply to a .
 */
class TypeDescriptorPermissionAttribute extends \System\Security\Permissions\CodeAccessSecurityAttribute
{
    /**
     * @var \System\Security\Permissions\TypeDescriptorPermissionFlags
     * Gets or sets the  for the .
     */
    public $Flags;

    /**
     * @var bool
     * Gets or sets a value that indicates whether the type descriptor can be accessed from partial trust.
     */
    public $RestrictedRegistrationAccess;

    /**
     * When overridden in a derived class, creates a permission object that can then be serialized into binary form and persistently stored along with the  in an assembly's metadata.
     * @return \System\Security\IPermission A serializable permission object.
     */
    public function CreatePermission() {}

}
