<?php
declare(strict_types=1);

namespace System\Security\Permissions;

/**
 * Stub generated from .NET type System.Security.Permissions.SiteIdentityPermissionAttribute
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Allows security actions for  to be applied to code using declarative security. This class cannot be inherited.
 */
class SiteIdentityPermissionAttribute extends \System\Security\Permissions\CodeAccessSecurityAttribute
{
    /**
     * @var string
     * Gets or sets the site name of the calling code.
     */
    public $Site;

    /**
     * Creates and returns a new instance of .
     * @return \System\Security\IPermission A  that corresponds to this attribute.
     */
    public function CreatePermission() {}

}
