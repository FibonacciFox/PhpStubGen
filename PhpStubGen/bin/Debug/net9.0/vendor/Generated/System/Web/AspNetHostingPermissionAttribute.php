<?php
declare(strict_types=1);

namespace System\Web;

/**
 * Stub generated from .NET type System.Web.AspNetHostingPermissionAttribute
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Allows security actions for  to be applied to code using declarative security. This class cannot be inherited.
 */
class AspNetHostingPermissionAttribute extends \System\Security\Permissions\CodeAccessSecurityAttribute
{
    /**
     * @var \System\Web\AspNetHostingPermissionLevel
     * Gets or sets the current hosting permission level.
     */
    public $Level;

    /**
     * Creates a new  with the permission level previously set by the  property.
     * @return \System\Security\IPermission An  that is the new .
     */
    public function CreatePermission() {}

}
