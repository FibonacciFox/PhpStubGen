<?php
declare(strict_types=1);

namespace System\Security\Permissions;

/**
 * Stub generated from .NET type System.Security.Permissions.FileDialogPermissionAttribute
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Allows security actions for  to be applied to code using declarative security. This class cannot be inherited.
 */
class FileDialogPermissionAttribute extends \System\Security\Permissions\CodeAccessSecurityAttribute
{
    /**
     * @var bool
     * Gets or sets a value indicating whether permission to open files through the file dialog is declared.
     */
    public $Open;

    /**
     * @var bool
     * Gets or sets a value indicating whether permission to save files through the file dialog is declared.
     */
    public $Save;

    /**
     * Creates and returns a new .
     * @return \System\Security\IPermission A  that corresponds to this attribute.
     */
    public function CreatePermission() {}

}
