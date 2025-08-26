<?php
declare(strict_types=1);

namespace System\Net\NetworkInformation;

/**
 * Stub generated from .NET type System.Net.NetworkInformation.NetworkInformationPermissionAttribute
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Allows security actions for  to be applied to code using declarative security.
 */
class NetworkInformationPermissionAttribute extends \System\Security\Permissions\CodeAccessSecurityAttribute
{
    /**
     * @var string
     * Gets or sets the network information access level.
     */
    public $Access;

    /**
     * Creates and returns a new  object.
     * @return \System\Security\IPermission A  that corresponds to this attribute.
     */
    public function CreatePermission() {}

}
