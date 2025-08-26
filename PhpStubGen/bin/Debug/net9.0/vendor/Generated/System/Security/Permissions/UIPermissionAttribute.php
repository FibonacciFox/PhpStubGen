<?php
declare(strict_types=1);

namespace System\Security\Permissions;

/**
 * Stub generated from .NET type System.Security.Permissions.UIPermissionAttribute
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Allows security actions for  to be applied to code using declarative security. This class cannot be inherited.
 */
class UIPermissionAttribute extends \System\Security\Permissions\CodeAccessSecurityAttribute
{
    /**
     * @var \System\Security\Permissions\UIPermissionClipboard
     * Gets or sets the type of access to the clipboard that is permitted.
     */
    public $Clipboard;

    /**
     * @var \System\Security\Permissions\UIPermissionWindow
     * Gets or sets the type of access to the window resources that is permitted.
     */
    public $Window;

    /**
     * Creates and returns a new .
     * @return \System\Security\IPermission A  that corresponds to this attribute.
     */
    public function CreatePermission() {}

}
