<?php
declare(strict_types=1);

namespace System\Security\Permissions;

/**
 * Stub generated from .NET type System.Security.Permissions.WebBrowserPermissionAttribute
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Allows security actions for  to be applied to code using declarative security.
 */
class WebBrowserPermissionAttribute extends \System\Security\Permissions\CodeAccessSecurityAttribute
{
    /**
     * @var \System\Security\Permissions\WebBrowserPermissionLevel
     * Gets or sets the current Web browser permission level for the .
     */
    public $Level;

    /**
     * Creates and returns a new instance of the  class.
     * @return \System\Security\IPermission A  corresponding to the security declaration.
     */
    public function CreatePermission() {}

}
