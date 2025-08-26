<?php
declare(strict_types=1);

namespace System\Security\Permissions;

/**
 * Stub generated from .NET type System.Security.Permissions.IsolatedStoragePermissionAttribute
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Allows security actions for  to be applied to code using declarative security.
 */
abstract class IsolatedStoragePermissionAttribute extends \System\Security\Permissions\CodeAccessSecurityAttribute
{
    /**
     * @var int
     * Gets or sets the maximum user storage quota size.
     */
    public $UserQuota;

    /**
     * @var \System\Security\Permissions\IsolatedStorageContainment
     * Gets or sets the level of isolated storage that should be declared.
     */
    public $UsageAllowed;

}
