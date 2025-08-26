<?php
declare(strict_types=1);

namespace System\Drawing\Printing;

/**
 * Stub generated from .NET type System.Drawing.Printing.PrintingPermissionAttribute
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Allows declarative printing permission checks.
 */
class PrintingPermissionAttribute extends \System\Security\Permissions\CodeAccessSecurityAttribute
{
    /**
     * @var \System\Drawing\Printing\PrintingPermissionLevel
     * Gets or sets the type of printing allowed.
     */
    public $Level;

    /**
     * Creates the permission based on the requested access levels, which are set through the  property on the attribute.
     * @return \System\Security\IPermission An  that represents the created permission.
     */
    public function CreatePermission() {}

}
