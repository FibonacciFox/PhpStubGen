<?php
declare(strict_types=1);

namespace System\Security\Permissions;

/**
 * Stub generated from .NET type System.Security.Permissions.DataProtectionPermissionAttribute
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Allows security actions for  to be applied to code using declarative security. This class cannot be inherited.
 */
class DataProtectionPermissionAttribute extends \System\Security\Permissions\CodeAccessSecurityAttribute
{
    /**
     * @var \System\Security\Permissions\DataProtectionPermissionFlags
     * Gets or sets the data protection permissions.
     */
    public $Flags;

    /**
     * @var bool
     * Gets or sets a value indicating whether data can be encrypted using the  class.
     */
    public $ProtectData;

    /**
     * @var bool
     * Gets or sets a value indicating whether data can be unencrypted using the  class.
     */
    public $UnprotectData;

    /**
     * @var bool
     * Gets or sets a value indicating whether memory can be encrypted using the  class.
     */
    public $ProtectMemory;

    /**
     * @var bool
     * Gets or sets a value indicating whether memory can be unencrypted using the  class.
     */
    public $UnprotectMemory;

    /**
     * Creates and returns a new .
     * @return \System\Security\IPermission A  that corresponds to the attribute.
     */
    public function CreatePermission() {}

}
