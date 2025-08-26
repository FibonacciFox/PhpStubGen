<?php
declare(strict_types=1);

namespace System\Security\Permissions;

/**
 * Stub generated from .NET type System.Security.Permissions.EnvironmentPermissionAttribute
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Allows security actions for  to be applied to code using declarative security. This class cannot be inherited.
 */
class EnvironmentPermissionAttribute extends \System\Security\Permissions\CodeAccessSecurityAttribute
{
    /**
     * @var string
     * Sets full access for the environment variables specified by the string value.
     */
    public $All;

    /**
     * @var string
     * Gets or sets read access for the environment variables specified by the string value.
     */
    public $Read;

    /**
     * @var string
     * Gets or sets write access for the environment variables specified by the string value.
     */
    public $Write;

    /**
     * Creates and returns a new .
     * @return \System\Security\IPermission An  that corresponds to this attribute.
     */
    public function CreatePermission() {}

}
